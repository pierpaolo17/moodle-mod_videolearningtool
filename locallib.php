<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Video Learning Tool plugin file.
 *
 * @package   mod_videolearningtool
 * @copyright 2026 videotrack contributors
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded -- Deliberate defence-in-depth access guard.
defined('MOODLE_INTERNAL') || die();

/**
 * Reads an integer mod_videolearningtool configuration value while preserving explicit zero values.
 *
 * This variant returns the default only when the setting is missing or invalid. It is useful
 * for settings where 0 has a documented meaning, such as disabling a feature.
 *
 * @param string $name mod_videolearningtool setting name without component prefix.
 * @param int $default Default value when the setting is missing or invalid.
 * @param int $min Inclusive lower bound.
 * @param int $max Inclusive upper bound.
 * @return int Bounded mod_videolearningtool setting value.
 */
function videolearningtool_get_config_int(string $name, int $default, int $min, int $max): int {
    if ($min > $max) {
        throw new \coding_exception(
            "videolearningtool_get_config_int: min ({$min}) must not exceed max ({$max}) for setting '{$name}'"
        );
    }
    $value = get_config('mod_videolearningtool', $name);
    if ($value === false || $value === null || $value === '' || !is_numeric($value)) {
        $value = $default;
    }
    $value = (int)$value;
    return max($min, min($max, $value));
}

/**
 * Parses and normalises an absolute HTTPS media URL.
 *
 * The returned host is lowercase without a trailing dot, the path has repeated
 * slashes collapsed and the query key is always present. Provider-specific
 * host and path rules remain the responsibility of the caller.
 *
 * @param string $url Candidate media URL.
 * @return array<string, mixed>|null Normalised parse_url parts, or null for unsafe/invalid input.
 */
function videolearningtool_parse_https_media_url(string $url): ?array {
    if ($url === '' || preg_match('/[\r\n]/', $url)) {
        return null;
    }

    $parts = parse_url(trim($url));
    if (!is_array($parts)) {
        return null;
    }

    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    $host = strtolower(rtrim((string)($parts['host'] ?? ''), '.'));
    if ($scheme !== 'https' || $host === '') {
        return null;
    }

    $parts['host'] = $host;
    $parts['path'] = (string)preg_replace('~/+~', '/', (string)($parts['path'] ?? ''));
    $parts['query'] = (string)($parts['query'] ?? '');
    return $parts;
}

/**
 * Returns a valid YouTube video identifier or null.
 *
 * @param mixed $candidate Candidate value, including values produced by parse_str().
 * @return string|null Canonical 11-character identifier.
 */
function videolearningtool_normalise_youtube_video_id(mixed $candidate): ?string {
    return is_string($candidate) && preg_match('/^[A-Za-z0-9_-]{11}$/', $candidate)
        ? $candidate
        : null;
}

/**
 * Extracts the 11-character YouTube video ID from a URL.
 *
 * @param  string      $url
 * @return string|null
 */
function videolearningtool_extract_videoid(string $url): ?string {
    $parts = videolearningtool_parse_https_media_url($url);
    if ($parts === null) {
        return null;
    }

    $host = $parts['host'];
    $host = preg_replace('/^(?:www|m|music)\./', '', $host);
    $path = $parts['path'];

    if ($host === 'youtu.be') {
        $candidate = ltrim($path, '/');
        $candidate = explode('/', $candidate, 2)[0];
        return videolearningtool_normalise_youtube_video_id($candidate);
    }

    if (!in_array($host, ['youtube.com', 'youtube-nocookie.com'], true)) {
        return null;
    }

    if ($path === '/watch') {
        parse_str($parts['query'], $queryparams);
        return videolearningtool_normalise_youtube_video_id($queryparams['v'] ?? null);
    }

    if (preg_match('~^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})(?:/)?$~', $path, $matches)) {
        return $matches[1];
    }

    return null;
}

/**
 * Extracts the Vimeo numeric video ID from a Vimeo URL.
 *
 * @param  string      $url
 * @return string|null
 */
function videolearningtool_extract_vimeo_id(string $url): ?string {
    $parts = videolearningtool_parse_https_media_url($url);
    if ($parts === null) {
        return null;
    }

    $host = preg_replace('/^www\./', '', $parts['host']);
    if (!in_array($host, ['vimeo.com', 'player.vimeo.com'], true)) {
        return null;
    }

    $path = $parts['path'];
    $patterns = [
        '~^/(?:video/)?(\d+)(?:/[A-Za-z0-9_-]{6,})?/?$~',
        '~^/(?:channels/[^/]+|groups/[^/]+/videos|showcase/\d+)/(?P<id>\d+)(?:/[A-Za-z0-9_-]{6,})?/?$~',
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $path, $matches)) {
            return $matches['id'] ?? $matches[1];
        }
    }
    return null;
}

/**
 * Returns the effective list of allowed playback speeds for an activity.
 * If the instance has its own playbackspeeds, those override the site default.
 * The effective list respects whether rate changes are enabled and the stricter of the site and instance caps.
 *
 * @param  stdClass  $videolearningtool  Instance record.
 * @return float[]                Sorted array of speed values.
 */
function videolearningtool_get_playback_speeds(stdClass $videolearningtool): array {
    if (isset($videolearningtool->allowplaybackratechange) && empty($videolearningtool->allowplaybackratechange)) {
        return [1.0];
    }

    $raw = !empty($videolearningtool->playbackspeeds)
        ? $videolearningtool->playbackspeeds
        : (string)get_config('mod_videolearningtool', 'playbackspeeds');

    $speeds = videolearningtool_normalise_playback_speeds((string)$raw);
    $speeds = videolearningtool_cap_playback_speeds($speeds, videolearningtool_effective_playback_rate_cap($videolearningtool));
    return videolearningtool_ensure_normal_playback_speed($speeds);
}

/**
 * Parses and normalises a configured playback-speed list.
 *
 * @param string $raw Comma- or newline-separated speed values.
 * @return float[] Sorted, unique and bounded speed values.
 */
function videolearningtool_normalise_playback_speeds(string $raw): array {
    if (empty($raw)) {
        $raw = '0.75,1,1.25,1.5,2';
    }
    $speeds = array_filter(array_map('floatval', preg_split('/[,\n]+/', $raw)), function ($speed) {
        return is_finite($speed) && $speed > 0 && $speed <= 4;
    });
    sort($speeds);
    $speeds = array_values(array_unique($speeds));
    if (empty($speeds)) {
        return [1.0];
    }
    return $speeds;
}

/**
 * Returns the strictest positive site or activity playback-rate cap.
 *
 * @param stdClass $videolearningtool Instance record.
 * @return float Zero when no cap is active.
 */
function videolearningtool_effective_playback_rate_cap(stdClass $videolearningtool): float {
    $sitecap = videolearningtool_get_max_playback_rate();
    $instancecapraw = (int)($videolearningtool->maxplaybackrate ?? 0);
    $instancecap = $instancecapraw > 0 ? round(max(25, min(400, $instancecapraw)) / 100.0, 4) : 0.0;
    $caps = array_values(array_filter([$sitecap, $instancecap], static function (float $cap): bool {
        return $cap > 0;
    }));
    return $caps ? min($caps) : 0.0;
}

/**
 * Applies an effective playback-rate cap to a normalised speed list.
 *
 * @param float[] $speeds Normalised playback speeds.
 * @param float $effectivecap Effective cap, or zero when disabled.
 * @return float[]
 */
function videolearningtool_cap_playback_speeds(array $speeds, float $effectivecap): array {
    if ($effectivecap <= 0) {
        return $speeds;
    }
    return array_values(array_filter($speeds, static function (float $speed) use ($effectivecap): bool {
        return $speed <= ($effectivecap + 0.001);
    }));
}

/**
 * Guarantees that normal 1x playback remains available.
 *
 * @param float[] $speeds Capped playback speeds.
 * @return float[] Sorted, unique playback speeds containing 1x.
 */
function videolearningtool_ensure_normal_playback_speed(array $speeds): array {
    // Normal speed is always available; site/instance settings should never make
    // a standard 1x playback request invalid.
    if (!in_array(1.0, $speeds, true)) {
        $speeds[] = 1.0;
        sort($speeds);
    }
    return array_values(array_unique($speeds));
}

/**
 * Returns playback speeds accepted for telemetry writes.
 *
 * Learner-selectable speeds remain governed by videolearningtool_get_playback_speeds().
 * When forward seeking is disabled, the player may temporarily force the
 * configured blocked-seek penalty speed. That internal recovery speed must also
 * be accepted by save_segment even when it is not normally selectable.
 *
 * @param stdClass $videolearningtool Instance record.
 * @return float[] Sorted telemetry-safe speed values.
 */
function videolearningtool_get_tracking_playback_speeds(stdClass $videolearningtool): array {
    $speeds = videolearningtool_get_playback_speeds($videolearningtool);

    if (empty($videolearningtool->allowseekforward)) {
        $blockedseekrate = (int)($videolearningtool->blockedseekplaybackrate ?? 50);
        if (!in_array($blockedseekrate, [50, 75, 100], true)) {
            $blockedseekrate = 50;
        }
        $penalty = round($blockedseekrate / 100.0, 2);
        if (!in_array($penalty, $speeds, true)) {
            $speeds[] = $penalty;
            sort($speeds);
        }
    }

    return array_values(array_unique($speeds));
}

/**
 * Returns the site-wide maximum playback rate cap (0 = no limit).
 *
 * @return float  Max allowed rate, e.g. 1.5. 0 means uncapped.
 */
function videolearningtool_get_max_playback_rate(): float {
    // The value is stored in hundredths (150 = 1.5x) to avoid floating-point imprecision.
    // Return the corresponding float (1.5), or 0.0 when there is no limit.
    $val = (int)get_config('mod_videolearningtool', 'maxplaybackrate');
    $val = max(0, min(400, $val));
    return $val > 0 ? round($val / 100.0, 4) : 0.0;
}

/**
 * Returns a playback checkbox name that PHP preserves when parsing a browser POST.
 *
 * @param string $rate Canonical decimal playback rate.
 * @return string Stable flat form element name.
 */
function videolearningtool_playback_speed_field_name(string $rate): string {
    return 'playbackspeed_' . str_replace('.', '_', $rate);
}

/**
 * Returns the site-wide available playback speeds as configured by the admin.
 *
 * @return float[]
 */
function videolearningtool_get_site_playback_speeds(): array {
    $raw = (string)get_config('mod_videolearningtool', 'playbackspeeds');
    if (empty($raw)) {
        $raw = '0.75,1,1.25,1.5,2';
    }
    $speeds = array_filter(array_map('floatval', preg_split('/[,\n]+/', $raw)), function ($speed) {
        return is_finite($speed) && $speed > 0 && $speed <= 4;
    });
    sort($speeds);
    $speeds = array_values(array_unique($speeds));
    return empty($speeds) ? [1.0] : $speeds;
}

/**
 * Formats a number of seconds into a human-readable MM:SS or H:MM:SS string.
 *
 * @param  float  $seconds  Duration in seconds (will be rounded to nearest integer).
 * @return string           Formatted time string, e.g. "01:23" or "1:02:03".
 */
function videolearningtool_format_seconds(float $seconds): string {
    $seconds = max(0, (int)round($seconds));
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    if ($hours > 0) {
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
    return sprintf('%02d:%02d', $minutes, $secs);
}

/**
 * Formats a video timestamp using the video's total duration to select MM:SS or HH:MM:SS.
 *
 * @param float $seconds Position in seconds.
 * @param float $duration Total video duration in seconds.
 * @return string Formatted timestamp.
 */
function videolearningtool_format_video_timestamp(float $seconds, float $duration): string {
    $seconds = max(0, (int)round($seconds));
    $duration = max(0, (int)round($duration));
    if (max($seconds, $duration) < 3600) {
        return sprintf('%02d:%02d', floor($seconds / 60), $seconds % 60);
    }
    return sprintf(
        '%02d:%02d:%02d',
        floor($seconds / 3600),
        floor(($seconds % 3600) / 60),
        $seconds % 60
    );
}

/**
 * Parses seconds, MM:SS or HH:MM:SS into a non-negative number of seconds.
 *
 * @param string $value User-entered video time.
 * @return float|null Parsed seconds, or null for empty/invalid input.
 */
function videolearningtool_parse_video_timestamp(string $value): ?float {
    $value = trim($value);
    if ($value === '') {
        return null;
    }
    if (is_numeric($value)) {
        return max(0.0, (float)$value);
    }

    if (
        !preg_match(
            '/^(?:(?<hours>[0-9]+):)?(?<minutes>[0-9]+):(?<seconds>[0-9]+)$/D',
            $value,
            $matches
        )
    ) {
        return null;
    }

    $hours = (int)($matches['hours'] ?? 0);
    $minutes = (int)$matches['minutes'];
    $seconds = (int)$matches['seconds'];
    if ($minutes > 59 || $seconds > 59) {
        return null;
    }
    return (float)(($hours * 3600) + ($minutes * 60) + $seconds);
}

/**
 * Parses a report filter time in MM:SS or HH:MM:SS format.
 *
 * @param string $value User-entered report filter time.
 * @return float|null Parsed seconds, or null for empty/invalid input.
 */
function videolearningtool_parse_report_timestamp(string $value): ?float {
    $value = trim($value);
    if ($value === '') {
        return null;
    }
    if (!preg_match('/^(?:[0-9]+:[0-5][0-9]|[0-9]+:[0-5][0-9]:[0-5][0-9])$/', $value)) {
        return null;
    }
    return videolearningtool_parse_video_timestamp($value);
}

/**
 * Builds a human-readable notice string describing the reaction requirements
 * for this activity. Used as the default reaction notice when the teacher
 * has not written a custom one.
 *
 * @param  stdClass  $videolearningtool  Instance record.
 * @param  array     $reactions   Array of reaction definition objects.
 * @return string                 Plain-text notice, or empty string if no requirements.
 */
function videolearningtool_build_required_reaction_notice(stdClass $videolearningtool, array $reactions): string {
    $parts = [];
    if (!empty($videolearningtool->reactionsrequired) && !empty($videolearningtool->minreactions)) {
        $parts[] = get_string('notice:minreactions', 'mod_videolearningtool', (int)$videolearningtool->minreactions);
    }
    if (!empty($videolearningtool->requireallreactiontypes) && $reactions) {
        $labels = array_map(static function ($reaction) {
            return $reaction->label;
        }, $reactions);
        $parts[] = get_string('notice:requiredtypes', 'mod_videolearningtool', implode(', ', $labels));
    }
    return implode(' ', $parts);
}

/**
 * Returns active reaction definitions for a videolearningtool instance, sorted by sortorder.
 * Results are request-cached to serve both the reaction buttons and table without duplicate DB queries.
 *
 * @param  int    $videolearningtoolid  Instance ID.
 * @return array                 Keyed array of reaction objects (id → stdClass).
 */
function videolearningtool_get_reactions(int $videolearningtoolid): array {
    global $DB;
    // Static cache to avoid repeated queries for the same activity in one request.
    static $cache = [];
    if (!isset($cache[$videolearningtoolid])) {
        $cache[$videolearningtoolid] = $DB->get_records(
            'videolearningtool_react',
            ['videolearningtoolid' => $videolearningtoolid, 'isdeleted' => 0],
            'sortorder ASC, id ASC'
        );
    }
    return $cache[$videolearningtoolid];
}

/**
 * Returns every reaction definition for a videolearningtool instance, including soft-deleted rows.
 *
 * This explicit API is intended for lifecycle operations that must preserve historical reaction references.
 * Results are request-cached independently from the active-only collection.
 *
 * @param int $videolearningtoolid Instance ID.
 * @return array Keyed array of reaction objects (id → stdClass).
 */
function videolearningtool_get_all_reactions(int $videolearningtoolid): array {
    global $DB;

    static $cache = [];
    if (!isset($cache[$videolearningtoolid])) {
        $cache[$videolearningtoolid] = $DB->get_records(
            'videolearningtool_react',
            ['videolearningtoolid' => $videolearningtoolid],
            'sortorder ASC, id ASC'
        );
    }
    return $cache[$videolearningtoolid];
}

/**
 * Returns a pluginfile URL for a stored reaction icon.
 *
 * @param \context_module $context Module context.
 * @param stdClass $reaction Reaction definition record.
 * @return string Pluginfile URL, or empty string when no safe file icon exists.
 */
function videolearningtool_reaction_icon_url(\context_module $context, stdClass $reaction): string {
    if (($reaction->icontype ?? '') !== 'file') {
        return '';
    }
    // Block external URLs: reaction icons must be Moodle pluginfile files.
    // External URLs may introduce tracking, mixed content or SSRF.
    if (!empty($reaction->iconvalue) && preg_match('~^https?://~', $reaction->iconvalue)) {
        return ''; // Ignore external URLs silently.
    }
    $fs = get_file_storage();
    $files = $fs->get_area_files(
        $context->id,
        'mod_videolearningtool',
        'reactionicon',
        (int)$reaction->id,
        'itemid, filepath, filename',
        false
    );
    if (!$files) {
        return '';
    }
    $file = reset($files);
    return moodle_url::make_pluginfile_url(
        $context->id,
        'mod_videolearningtool',
        'reactionicon',
        (int)$reaction->id,
        $file->get_filepath(),
        $file->get_filename(),
        false
    )->out(false);
}

/**
 * Renders a reaction icon with its visible accessible label.
 *
 * @param stdClass $reaction Reaction definition record.
 * @param \context_module|null $context Module context used for file icons.
 * @return string HTML fragment for the reaction icon.
 */
function videolearningtool_render_reaction_icon(
    stdClass $reaction,
    ?\context_module $context = null
): string {
    $label = s($reaction->label ?? '');
    $iconhtml = '';
    if (($reaction->icontype ?? 'emoji') === 'fa' && !empty($reaction->iconvalue)) {
        // Class names are validated when saved, but sanitise again before output
        // because reports may render older rows created before that validation.
        $classes = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', trim((string)$reaction->iconvalue));
        $iconhtml = html_writer::tag('i', '', [
            'class' => s($classes),
            'aria-hidden' => 'true',
        ]);
    } else if (($reaction->icontype ?? 'emoji') === 'file' && $context) {
        $url = videolearningtool_reaction_icon_url($context, $reaction);
        if ($url !== '') {
            $iconhtml = html_writer::empty_tag('img', [
                'src' => $url,
                'alt' => '',
                'aria-hidden' => 'true',
                'class' => 'videolearningtool-reaction-icon-file',
                'loading' => 'lazy',
            ]);
        }
    }
    if ($iconhtml === '') {
        $iconhtml = html_writer::span(
            s($reaction->iconvalue !== '' ? $reaction->iconvalue : $label),
            'videolearningtool-reaction-icon-text'
        );
    }
    return html_writer::span($iconhtml, 'videolearningtool-reaction-icon-wrapper')
        . ' '
        . html_writer::span($label, 'videolearningtool-reaction-label');
}


/**
 * Returns the curated fallback emoji catalogue used when Moodle/TinyMCE data is unavailable.
 *
 * @return array Suggested emoji values grouped by semantic category.
 */
function videolearningtool_get_fallback_reaction_emoji_catalog(): array {
    return [
        'feedback' => [
            '👍', '👎', '👌', '👏', '🙌', '🙏', '💪', '🤝', '👀', '🧠', '💡', '🎯',
            '⭐', '🌟', '✨', '🔥', '✅', '☑️', '❌', '⚠️', '❓', '❗', '💬', '📝',
        ],
        'faces' => [
            '😀', '😃', '😄', '😁', '😊', '🙂', '😉', '😍', '🤩', '😮', '😯', '😲',
            '🤔', '🧐', '😐', '😕', '🙁', '😟', '😢', '😴', '🤯', '😎', '🥳', '🙋',
        ],
        'learning' => [
            '📘', '📗', '📙', '📚', '📖', '✏️', '🖊️', '📌', '📍', '🔎', '🔍', '🧪',
            '🧬', '📊', '📈', '🧮', '🏫', '🎓', '🗣️', '👂', '⏱️', '⏳', '🔁', '🔒',
        ],
        'media' => [
            '▶️', '⏸️', '⏹️', '⏪', '⏩', '🔇', '🔈', '🔉', '🔊', '🎧', '🎬', '🎥',
            '📺', '💻', '📱', '🖥️', '⌨️', '🖱️', '🧭', '📡', '🔔', '🔕', '📷', '🖼️',
        ],
        'objects' => [
            '❤️', '💙', '💚', '💛', '🧡', '💜', '🤍', '💔', '🎉', '🎁', '🏆', '🥇',
            '🚀', '🌈', '☀️', '🌙', '🌍', '🧩', '🔑', '🛠️', '⚙️', '🧱', '🪄', '📎',
        ],
    ];
}

/**
 * Returns the full Moodle/TinyMCE emoji catalogue when available.
 *
 * Moodle 5.0 ships TinyMCE's native emoticons database in core. Reusing that
 * data keeps the reaction picker aligned with Moodle's own Emoji dialog while
 * still preserving a local fallback for non-standard installations.
 *
 * @return array Emoji values grouped by TinyMCE category.
 */
function videolearningtool_get_moodle_reaction_emoji_catalog(): array {
    global $CFG;

    $path = $CFG->dirroot . '/lib/editor/tiny/js/tinymce/plugins/emoticons/js/emojis.js';
    if (!is_readable($path)) {
        return videolearningtool_get_fallback_reaction_emoji_catalog();
    }

    $source = file_get_contents($path);
    if ($source === false) {
        return videolearningtool_get_fallback_reaction_emoji_catalog();
    }

    return videolearningtool_parse_moodle_reaction_emoji_source($source);
}

/**
 * Parses Moodle's bundled TinyMCE emoji source into a reaction catalogue.
 *
 * The parser ignores TinyMCE entries represented as HTML images and falls back
 * to the plugin catalogue when the bundled source cannot produce usable emoji.
 *
 * @param string $source TinyMCE emoji JavaScript source.
 * @return array Emoji values grouped by TinyMCE category.
 */
function videolearningtool_parse_moodle_reaction_emoji_source(string $source): array {
    $matches = [];
    preg_match_all('/char:"((?:\\\\.|[^"\\\\])*)".*?category:"([a-z_]+)"/u', $source, $matches, PREG_SET_ORDER);
    if (!$matches) {
        return videolearningtool_get_fallback_reaction_emoji_catalog();
    }

    $catalogue = [];
    foreach ($matches as $match) {
        $char = stripcslashes($match[1]);
        if ($char === '' || strpos($char, '<img') !== false) {
            continue;
        }
        $category = $match[2];
        if (!isset($catalogue[$category])) {
            $catalogue[$category] = [];
        }
        $catalogue[$category][$char] = $char;
    }

    if (!$catalogue) {
        return videolearningtool_get_fallback_reaction_emoji_catalog();
    }

    foreach ($catalogue as $category => $values) {
        $catalogue[$category] = array_values($values);
    }

    return $catalogue;
}

/**
 * Returns reaction icon values grouped by type and theme.
 *
 * The emoji catalogue is loaded from Moodle's bundled TinyMCE emoticons
 * database when available. Teachers can still type custom values manually; the
 * catalogue only provides a searchable, accessible picker for common cases.
 *
 * @return array Suggested values grouped by icon type and semantic category.
 */
function videolearningtool_get_reaction_icon_catalog(): array {
    return [
        'emoji' => videolearningtool_get_moodle_reaction_emoji_catalog(),
        'fa' => [
            'feedback' => [
                'fa-regular fa-thumbs-up', 'fa-regular fa-thumbs-down', 'fa-regular fa-heart',
                'fa-regular fa-star', 'fa-regular fa-face-smile', 'fa-regular fa-face-surprise',
                'fa-regular fa-face-meh', 'fa-regular fa-face-frown', 'fa-regular fa-circle-question',
                'fa-solid fa-check', 'fa-solid fa-xmark', 'fa-solid fa-triangle-exclamation',
                'fa-solid fa-circle-exclamation', 'fa-solid fa-lightbulb', 'fa-solid fa-bullseye',
            ],
            'learning' => [
                'fa-solid fa-book', 'fa-solid fa-book-open', 'fa-solid fa-graduation-cap',
                'fa-solid fa-school', 'fa-solid fa-pen', 'fa-solid fa-pencil', 'fa-solid fa-marker',
                'fa-solid fa-list-check', 'fa-solid fa-clipboard-check', 'fa-solid fa-magnifying-glass',
                'fa-solid fa-chart-line', 'fa-solid fa-chart-column', 'fa-solid fa-brain',
                'fa-solid fa-flask', 'fa-solid fa-calculator', 'fa-solid fa-language',
            ],
            'media' => [
                'fa-solid fa-circle-play', 'fa-solid fa-circle-pause', 'fa-solid fa-circle-stop',
                'fa-solid fa-play', 'fa-solid fa-pause', 'fa-solid fa-stop', 'fa-solid fa-backward',
                'fa-solid fa-forward', 'fa-solid fa-volume-xmark', 'fa-solid fa-volume-low',
                'fa-solid fa-volume-high', 'fa-solid fa-closed-captioning', 'fa-solid fa-expand',
                'fa-solid fa-compress', 'fa-solid fa-video', 'fa-solid fa-headphones',
            ],
            'communication' => [
                'fa-regular fa-comment', 'fa-regular fa-comments', 'fa-regular fa-envelope',
                'fa-solid fa-comment', 'fa-solid fa-comments', 'fa-solid fa-reply', 'fa-solid fa-share',
                'fa-solid fa-bell', 'fa-regular fa-bell', 'fa-solid fa-bullhorn', 'fa-solid fa-circle-info',
                'fa-solid fa-user', 'fa-solid fa-user-group', 'fa-solid fa-users', 'fa-solid fa-hand',
            ],
            'status' => [
                'fa-solid fa-lock', 'fa-solid fa-unlock', 'fa-solid fa-shield-halved',
                'fa-solid fa-key', 'fa-solid fa-flag', 'fa-regular fa-flag', 'fa-solid fa-bookmark',
                'fa-regular fa-bookmark', 'fa-solid fa-clock', 'fa-regular fa-clock', 'fa-solid fa-hourglass-half',
                'fa-solid fa-rotate', 'fa-solid fa-arrows-rotate', 'fa-solid fa-link', 'fa-solid fa-paperclip',
            ],
        ],
    ];
}

/**
 * Returns common icon values suggested for reaction icons.
 *
 * @return array Suggested values grouped by icon type.
 */
function videolearningtool_get_reaction_icon_suggestions(): array {
    $suggestions = [];
    foreach (videolearningtool_get_reaction_icon_catalog() as $type => $categories) {
        $suggestions[$type] = [];
        foreach ($categories as $values) {
            $suggestions[$type] = array_merge($suggestions[$type], $values);
        }
        $suggestions[$type] = array_values(array_unique($suggestions[$type]));
    }
    return $suggestions;
}

/**
 * Builds a HTML datalist for reaction icon values.
 *
 * @param string $id Element id to use for the datalist.
 * @return string HTML datalist markup.
 */
function videolearningtool_reaction_icon_datalist(string $id): string {
    $html = html_writer::start_tag('datalist', ['id' => $id]);
    foreach (videolearningtool_get_reaction_icon_suggestions() as $type => $values) {
        $typename = get_string('icontype:' . $type, 'mod_videolearningtool');
        foreach ($values as $value) {
            $html .= html_writer::empty_tag('option', [
                'value' => $value,
                'label' => $typename . ': ' . $value,
            ]);
        }
    }
    $html .= html_writer::end_tag('datalist');
    return $html;
}

/**
 * Builds an accessible visual picker for reaction icon values.
 *
 * The text input remains the source of truth so teachers can still type any
 * supported emoji or Font Awesome class manually. The picker opens a searchable
 * modal catalogue grouped by type and theme, then writes the selected value into
 * that input and shows a live preview.
 *
 * @param string $targetname Name attribute of the input to update.
 * @param string $typetargetname Name attribute of the icon type select.
 * @return string HTML picker markup.
 */
function videolearningtool_reaction_icon_picker(string $targetname, string $typetargetname = ''): string {
    $catalogue = videolearningtool_get_reaction_icon_catalog();
    $pickerid = 'videolearningtool-icon-picker-' . substr(sha1($targetname . '|' . $typetargetname), 0, 12);
    $html = html_writer::start_div('videolearningtool-icon-picker', [
        'data-videolearningtool-icon-target' => $targetname,
        'data-videolearningtool-icon-type-target' => $typetargetname,
    ]);
    $html .= html_writer::start_div('videolearningtool-icon-picker-summary');
    $html .= html_writer::span('', 'videolearningtool-icon-picker-current', [
        'aria-hidden' => 'true',
    ]);
    $html .= html_writer::tag(
        'button',
        get_string('reactioniconpicker:open', 'mod_videolearningtool'),
        [
            'type' => 'button',
            'class' => 'btn btn-secondary btn-sm videolearningtool-icon-picker-open',
            'aria-haspopup' => 'dialog',
            'aria-controls' => $pickerid,
        ]
    );
    $html .= html_writer::end_div();
    $html .= html_writer::start_div('videolearningtool-icon-picker-dialog', [
        'id' => $pickerid,
        'role' => 'dialog',
        'aria-modal' => 'true',
        'aria-labelledby' => $pickerid . '-title',
        'hidden' => 'hidden',
    ]);
    $html .= html_writer::start_div('videolearningtool-icon-picker-panel');
    $html .= videolearningtool_reaction_icon_picker_header($pickerid);
    $html .= videolearningtool_reaction_icon_picker_tabs();
    $html .= videolearningtool_reaction_icon_picker_body($catalogue);
    $html .= html_writer::end_div();
    $html .= html_writer::end_div();
    $html .= html_writer::end_div();
    return $html;
}

/**
 * Builds the title, close control and search field for the reaction picker.
 *
 * @param string $pickerid Deterministic picker element id.
 * @return string HTML header markup.
 */
function videolearningtool_reaction_icon_picker_header(string $pickerid): string {
    $html = html_writer::start_div('videolearningtool-icon-picker-header');
    $html .= html_writer::tag(
        'h4',
        get_string('reactioniconpicker', 'mod_videolearningtool'),
        ['id' => $pickerid . '-title', 'class' => 'videolearningtool-icon-picker-title']
    );
    $html .= html_writer::tag(
        'button',
        html_writer::span('&times;', '', ['aria-hidden' => 'true']),
        [
            'type' => 'button',
            'class' => 'btn btn-link videolearningtool-icon-picker-close',
            'aria-label' => get_string('reactioniconpicker:close', 'mod_videolearningtool'),
        ]
    );
    $html .= html_writer::end_div();
    $html .= html_writer::tag(
        'label',
        get_string('reactioniconpicker:search', 'mod_videolearningtool'),
        ['for' => $pickerid . '-search', 'class' => 'visually-hidden']
    );
    $html .= html_writer::empty_tag('input', [
        'type' => 'search',
        'id' => $pickerid . '-search',
        'class' => 'form-control videolearningtool-icon-picker-search',
        'placeholder' => get_string('reactioniconpicker:search', 'mod_videolearningtool'),
    ]);
    return $html;
}

/**
 * Builds the icon-type tabs for the reaction picker.
 *
 * @return string HTML tab markup.
 */
function videolearningtool_reaction_icon_picker_tabs(): string {
    $html = '';
    $html .= html_writer::start_div('videolearningtool-icon-picker-tabs', ['role' => 'tablist']);
    foreach (['emoji', 'fa'] as $type) {
        $html .= html_writer::tag(
            'button',
            get_string('reactioniconpicker:' . $type, 'mod_videolearningtool'),
            [
                'type' => 'button',
                'class' => 'btn btn-outline-secondary btn-sm videolearningtool-icon-picker-tab',
                'data-icon-type' => $type,
            ]
        );
    }
    $html .= html_writer::end_div();
    return $html;
}

/**
 * Builds the grouped icon options and empty-search state for the reaction picker.
 *
 * @param array $catalogue Icon values grouped by type and semantic category.
 * @return string HTML catalogue markup.
 */
function videolearningtool_reaction_icon_picker_body(array $catalogue): string {
    $html = '';
    $html .= html_writer::start_div('videolearningtool-icon-picker-body');
    foreach ($catalogue as $type => $categories) {
        $html .= html_writer::start_div('videolearningtool-icon-picker-type', ['data-icon-type' => $type]);
        foreach ($categories as $category => $values) {
            $html .= html_writer::start_div('videolearningtool-icon-picker-group', ['data-icon-category' => $category]);
            $html .= html_writer::tag(
                'div',
                get_string('reactioniconcategory:' . $category, 'mod_videolearningtool'),
                ['class' => 'videolearningtool-icon-picker-group-title']
            );
            $html .= html_writer::start_div('videolearningtool-icon-picker-options');
            foreach ($values as $value) {
                $preview = $type === 'fa'
                    ? html_writer::tag('i', '', ['class' => $value, 'aria-hidden' => 'true'])
                    : html_writer::span($value, 'videolearningtool-icon-picker-emoji', ['aria-hidden' => 'true']);
                $keywords = $value . ' ' . $category . ' ' . get_string(
                    'reactioniconcategory:' . $category,
                    'mod_videolearningtool'
                );
                $html .= html_writer::tag(
                    'button',
                    $preview . html_writer::span($value, 'videolearningtool-icon-picker-value'),
                    [
                        'type' => 'button',
                        'class' => 'btn btn-light btn-sm videolearningtool-icon-choice',
                        'data-icon-type' => $type,
                        'data-icon-value' => $value,
                        'data-icon-search' => core_text::strtolower($keywords),
                        'aria-label' => get_string('reactioniconpicker:choose', 'mod_videolearningtool', $value),
                    ]
                );
            }
            $html .= html_writer::end_div();
            $html .= html_writer::end_div();
        }
        $html .= html_writer::end_div();
    }
    $html .= html_writer::tag(
        'div',
        get_string('reactioniconpicker:noresults', 'mod_videolearningtool'),
        ['class' => 'videolearningtool-icon-picker-empty', 'hidden' => 'hidden']
    );
    $html .= html_writer::end_div();
    return $html;
}

/**
 * Returns all reaction presets stored in config as a keyed array.
 *
 * @return array  ['preset_key' => ['name' => ..., 'reactions' => [...]], ...]
 */
function videolearningtool_get_all_presets(): array {
    $raw = get_config('mod_videolearningtool', 'reaction_presets');
    if (empty($raw)) {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/**
 * Saves the full presets array back to config.
 *
 * @param array $presets
 */
function videolearningtool_save_presets(array $presets): void {
    set_config('reaction_presets', json_encode(array_values($presets)), 'mod_videolearningtool');
}

/**
 * Returns presets formatted for a Moodle select element.
 * First option is always the empty "manual configuration" choice.
 *
 * @return array  ['' => '--- manual ---', 'key' => 'name', ...]
 */
function videolearningtool_get_preset_select_options(): array {
    $options = ['' => get_string('reactionpreset:none', 'mod_videolearningtool')];
    foreach (videolearningtool_get_all_presets() as $preset) {
        if (!empty($preset['key']) && !empty($preset['name'])) {
            $options[$preset['key']] = $preset['name'];
        }
    }
    return $options;
}

/**
 * Returns all presets as a flat array keyed by preset key, for the JS client.
 *
 * @return array  ['key' => ['name' => ..., 'reactions' => [...]], ...]
 */
function videolearningtool_get_all_presets_for_js(): array {
    $result = [];
    foreach (videolearningtool_get_all_presets() as $preset) {
        if (!empty($preset['key'])) {
            $result[$preset['key']] = $preset;
        }
    }
    return $result;
}

/**
 * Registers the AMD preset selector module for the mod_form page.
 * Called from mod_form.php definition() after the preset select element is added.
 *
 * @param int $repeatcount  Number of reaction rows in the form.
 */
function videolearningtool_require_preset_amd(int $repeatcount): void {
    global $PAGE;
    $PAGE->requires->js_call_amd('mod_videolearningtool/presets', 'init', [
        'id_reactionpreset_json',
        'id_reactionpreset',
        $repeatcount,
    ]);
}


/**
 * Reads an optional ISO date (YYYY-MM-DD) report filter safely.
 *
 * @param string $name Parameter name.
 * @return string Date string or empty string when invalid/omitted.
 */
function videolearningtool_optional_iso_date_param(string $name): string {
    $value = optional_param($name, '', PARAM_TEXT);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
}


/**
 * Returns forum types that can receive repeated student discussions from Video Learning Tool.
 *
 * @return string[] Allowed mod_forum type values.
 */
function videolearningtool_get_compatible_forum_types(): array {
    return ['general', 'qanda', 'blog'];
}

/**
 * Returns compatible Forum instances from one course, including module status metadata.
 *
 * @param int $courseid Course id.
 * @return array Forum records keyed by forum instance id.
 */
function videolearningtool_get_compatible_forums(int $courseid): array {
    global $DB;

    $types = videolearningtool_get_compatible_forum_types();
    [$typesql, $typeparams] = $DB->get_in_or_equal($types, SQL_PARAMS_NAMED, 'forumtype');
    $params = array_merge($typeparams, [
        'courseid' => $courseid,
        'modname' => 'forum',
    ]);
    $sql = "SELECT f.id, f.name, f.type, f.course, cm.id AS cmid, cm.visible,
                   cm.availability, cm.deletioninprogress
              FROM {forum} f
              JOIN {course_modules} cm ON cm.instance = f.id AND cm.course = f.course
              JOIN {modules} m ON m.id = cm.module AND m.name = :modname
             WHERE f.course = :courseid
                   AND f.type $typesql
                   AND cm.deletioninprogress = 0
          ORDER BY f.name ASC, f.id ASC";
    return $DB->get_records_sql($sql, $params);
}

/**
 * Builds form options for compatible forums in a course.
 *
 * @param int $courseid Course id.
 * @return array Forum id => formatted label.
 */
function videolearningtool_get_compatible_forum_options(int $courseid): array {
    $options = [];
    foreach (videolearningtool_get_compatible_forums($courseid) as $forum) {
        $context = context_module::instance((int)$forum->cmid);
        $label = format_string($forum->name, true, ['context' => $context]);
        $statuses = [];
        if (empty($forum->visible)) {
            $statuses[] = get_string('forum:statushidden', 'mod_videolearningtool');
        }
        if (!empty($forum->availability)) {
            $statuses[] = get_string('forum:statusrestricted', 'mod_videolearningtool');
        }
        if ($statuses) {
            $label .= ' (' . implode(', ', $statuses) . ')';
        }
        $options[(int)$forum->id] = $label;
    }
    return $options;
}

/**
 * Validates that a forum is a compatible destination in the given course.
 *
 * @param int $courseid Course id.
 * @param int $forumid Forum instance id.
 * @return bool Whether the forum is a valid configured destination.
 */
function videolearningtool_is_compatible_forum(int $courseid, int $forumid): bool {
    if ($courseid <= 0 || $forumid <= 0) {
        return false;
    }
    return isset(videolearningtool_get_compatible_forums($courseid)[$forumid]);
}

/**
 * Builds the default Forum discussion subject from the configured template.
 *
 * Supported placeholders are {timestamp} and {activity}. Unknown placeholders are preserved as plain text.
 *
 * @param stdClass $videolearningtool Video Learning Tool instance.
 * @param string $timestamp Formatted video timestamp.
 * @return string Sanitised Forum subject, limited to 255 characters.
 */
function videolearningtool_build_forum_subject(stdClass $videolearningtool, string $timestamp): string {
    $template = trim((string)($videolearningtool->forumsubjecttemplate ?? ''));
    if ($template === '') {
        $template = get_string('forum:subjecttemplatedefault', 'mod_videolearningtool');
    }
    $activity = clean_param(
        format_string((string)($videolearningtool->name ?? ''), true, ['escape' => false]),
        PARAM_TEXT
    );
    $subject = strtr($template, [
        '{timestamp}' => clean_param($timestamp, PARAM_TEXT),
        '{activity}' => $activity,
    ]);
    $subject = trim(clean_param($subject, PARAM_TEXT));
    if ($subject === '') {
        $subject = get_string('forum:defaultsubject', 'mod_videolearningtool', $timestamp);
    }
    return core_text::substr($subject, 0, 255);
}

/**
 * Builds the canonical replay URL for a timestamp and symmetric pre-roll window.
 *
 * @param int $cmid Video Learning Tool course-module id.
 * @param float $timestamp Exact video timestamp.
 * @param int $preroll Seconds before and after the timestamp.
 * @param float $duration Known video duration, or zero when unknown.
 * @return moodle_url Replay URL.
 */
function videolearningtool_build_replay_url(
    int $cmid,
    float $timestamp,
    int $preroll,
    float $duration = 0.0
): moodle_url {
    $timestamp = max(0.0, $timestamp);
    $preroll = max(0, $preroll);
    if ($duration > 0) {
        $timestamp = min($timestamp, $duration);
    }
    $start = max(0, (int)round($timestamp) - $preroll);
    $end = (int)round($timestamp) + $preroll;
    if ($duration > 0) {
        $end = min($end, (int)round($duration));
    }
    if ($end < $start) {
        $end = $start;
    }
    return new moodle_url('/mod/videolearningtool/view.php', [
        'id' => $cmid,
        'replaystart' => $start,
        'replayend' => $end,
    ]);
}
