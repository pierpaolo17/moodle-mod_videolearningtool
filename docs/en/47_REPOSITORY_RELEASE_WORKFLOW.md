# Repository and first-release workflow

Video Learning Tool **1.0.0** (`2026120100`), release candidate.

The repository is `pierpaolo17/moodle-mod_videolearningtool`. Keep `version.php`,
`classes`, `lang` and the other plugin files at its root. The install archive has
the single prefix `videolearningtool/`. One codebase targets Moodle 5.0–5.3 through
the six existing CI jobs; separate version branches are unnecessary at this stage.

## First push

The owner creates an empty repository without generated README/license files.
The assistant prepares and verifies code; the owner decides when to publish.
The source history can retain the internal predecessor's Git ancestors, without
pushing its old tags or treating them as releases of the new component.

Once the complete native-verified `videolearningtool-1.0.0.patch` has been delivered,
create a separate local clone. Do not apply it in the working/deployment checkout
of the old plugin. Example Git Bash sequence:

```bash
git clone https://github.com/pierpaolo17/videotrack.git moodle-mod_videolearningtool &&
cd moodle-mod_videolearningtool &&
git branch -m predecessor-main &&
git switch -c release/v1.0.0 7f859ec80e4a93937b0b3da29bba204379899738 &&
git remote rename origin predecessor &&
git remote add origin https://github.com/pierpaolo17/moodle-mod_videolearningtool.git &&
git apply --index "C:/Users/Pierpaolo/Downloads/videolearningtool-1.0.0.patch" &&
git diff --cached --stat &&
git commit -m "Start independent Video Learning Tool 1.0.0" &&
git push -u origin release/v1.0.0
```

After the candidate passes all six jobs, create the new repository's first `main`
from that accepted branch and push it. This is the initial main, not a merge into
the old repository's main. Set GitHub's default branch to `main` once it exists.
Protect it against force pushes/deletion and require the six actual CI contexts.
Keep Issues and Actions enabled and Actions permissions minimal (`contents: read`).
Publishing Marketplace versions remains an explicit owner operation.

```bash
git switch -c main release/v1.0.0 &&
git push -u origin main
```

## Installation and final archive

Use the independent component folder on an isolated test installation first.
Do not invoke the old `videotrack-update` helper: its repository and destination
remain tied to the previous component. A new sync/helper must use the new source
repository and the new destination folder explicitly.

The lifecycle gate is destructive and guards disposable GitHub Actions databases;
do not invoke it on a real site. Ordinary native build preparation does not install
or upgrade the Moodle database. Production diagnostic experiments are excluded
under the maintainer's zero-change requirement.

Final acceptance includes the new component's CI, actual install archive and
test-server validation. The owner creates the final tag and install ZIP locally:

```bash
git archive --format=zip --prefix=videolearningtool/ \
  --output=../videolearningtool-1.0.0.zip v1.0.0
sha256sum ../videolearningtool-1.0.0.zip
```

Create `v1.0.0` only on the accepted final commit. This source is currently RC;
stable maturity must be an explicit, reviewed release change with an increasing
Moodle version code if a prior candidate was installed. Do not overwrite tags.

The initial lifecycle has no historical VideoTrack upgrade branches. Later releases
add the actual accepted `v1.0.0` as their upgrade baseline. Backup, mixed-role and
YouTube 100% reports are tracked separately and not claimed fixed by this conversion.
