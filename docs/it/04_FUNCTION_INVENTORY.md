# Video Learning Tool 1.0.1 function inventory

1626 named PHP callables; 678 named AMD callables.

| Source | Callable | Purpose |
| --- | --- | --- |
| `.github/lifecycle/site.php:41` | `videolearningtool_ci_root` | Rifiuta ambienti non supportati e risolve la radice Moodle temporanea prima del bootstrap. |
| `.github/lifecycle/site.php:57` | `videolearningtool_ci_check` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `.github/lifecycle/site.php:74` | `videolearningtool_ci_rows` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `.github/lifecycle/site.php:91` | `videolearningtool_ci_related` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `.github/lifecycle/site.php:111` | `videolearningtool_ci_snapshot` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `.github/lifecycle/site.php:149` | `videolearningtool_ci_seed` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `.github/lifecycle/site.php:281` | `videolearningtool_ci_residue` | Helper di collaudo su sito CI temporaneo, solo repository; vedere le evidenze produzione per lo scope. |
| `amd/src/completion_requirements.js:38` | `normaliseText` | Normalizza il testo dei requisiti per confronti esatti e sicuri rispetto agli spazi introdotti dal tema. |
| `amd/src/completion_requirements.js:48` | `directListItems` | Restituisce le voci figlie dirette di un elenco nativo o ARIA. |
| `amd/src/completion_requirements.js:62` | `updateAccessibleAttribute` | Rimuove il prefisso composito dagli attributi accessibili opzionali dopo il raggruppamento visivo. |
| `amd/src/completion_requirements.js:76` | `groupDescription` | Sposta l’etichetta logica prima di un elenco con più requisiti preservando la voce di stato esistente. |
| `amd/src/completion_requirements.js:107` | `init` | Inizializza la presentazione localizzata e idempotente dei requisiti nella pagina attività Video Learning Tool. |
| `amd/src/core/adapter.js:74` | `normaliseProviderType` | Callable `normaliseProviderType` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:85` | `isKnownProviderType` | Callable `isKnownProviderType` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:96` | `getCapabilityDefinition` | Callable `getCapabilityDefinition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:105` | `getCapabilityMethods` | Callable `getCapabilityMethods` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:110` | `getCapabilityProperties` | Callable `getCapabilityProperties` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:136` | `isAvailable` | Callable `isAvailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:152` | `can` | Callable `can` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:170` | `hasCapability` | Callable `hasCapability` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:186` | `getCapabilities` | Callable `getCapabilities` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:204` | `canCurrentTime` | Callable `canCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:208` | `canDuration` | Callable `canDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:212` | `canPlay` | Callable `canPlay` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:216` | `canPause` | Callable `canPause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:220` | `canSeek` | Callable `canSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:224` | `canPlaybackRate` | Callable `canPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:228` | `canVolume` | Callable `canVolume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:232` | `canMute` | Callable `canMute` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:236` | `canPaused` | Callable `canPaused` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:240` | `canEnded` | Callable `canEnded` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:251` | `normaliseTime` | Callable `normaliseTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:272` | `resolveSkipTarget` | Callable `resolveSkipTarget` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:302` | `getCurrentTime` | Callable `getCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:329` | `getDuration` | Callable `getDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:358` | `normaliseVolume` | Callable `normaliseVolume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:376` | `getVolume` | Callable `getVolume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:404` | `setVolume` | Callable `setVolume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:428` | `isMuted` | Callable `isMuted` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:456` | `setMuted` | Callable `setMuted` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:479` | `getPlaybackRate` | Callable `getPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:510` | `setPlaybackRate` | Callable `setPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:537` | `isPaused` | Callable `isPaused` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:566` | `isEnded` | Callable `isEnded` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:611` | `run` | Callable `run` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:612` | `logFailure` | Callable `logFailure` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:644` | `play` | Callable `play` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:656` | `pause` | Callable `pause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/adapter.js:669` | `seek` | Callable `seek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api.js:63` | `call` | Callable `call` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api.js:89` | `attemptRequest` | Callable `attemptRequest` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api.js:138` | `buildSegmentArgs` | Callable `buildSegmentArgs` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api.js:178` | `saveSegment` | Callable `saveSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api.js:202` | `beginPlayback` | Callable nominato `beginPlayback` nel modulo; consultare JSDoc e chiamanti per parametri ed effetti collaterali. |
| `amd/src/core/api.js:216` | `clearPending` | Callable nominato `clearPending` nel modulo; consultare JSDoc e chiamanti per parametri ed effetti collaterali. |
| `amd/src/core/api.js:253` | `cancelPlaybackStart` | Callable nominato `cancelPlaybackStart` nel modulo; consultare JSDoc e chiamanti per parametri ed effetti collaterali. |
| `amd/src/core/api/error.js:29` | `getNetworkState` | Callable `getNetworkState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:41` | `isBrowserOffline` | Callable `isBrowserOffline` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:51` | `getErrorCode` | Callable `getErrorCode` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:67` | `getErrorMessage` | Callable `getErrorMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:83` | `getErrorStatus` | Callable `getErrorStatus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:99` | `classifyAjaxError` | Callable `classifyAjaxError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:145` | `normaliseAjaxError` | Callable `normaliseAjaxError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/error.js:171` | `isTransientAjaxError` | Callable `isTransientAjaxError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/retry.js:24` | `getRetryJitter` | Callable `getRetryJitter` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/retry.js:52` | `normalizeRetryCount` | Callable `normalizeRetryCount` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/retry.js:67` | `delay` | Callable `delay` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/scope.js:18` | `createRequestScope` | Callable `createRequestScope` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/scope.js:28` | `nextToken` | Callable `nextToken` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/scope.js:43` | `isCurrent` | Callable `isCurrent` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/scope.js:55` | `resolveIfCurrent` | Callable `resolveIfCurrent` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/transport.js:27` | `withTimeout` | Callable `withTimeout` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/transport.js:60` | `send` | Callable `send` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:55` | `normaliseMethodName` | Callable `normaliseMethodName` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:73` | `createValidationError` | Callable `createValidationError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:87` | `isPlainObject` | Callable `isPlainObject` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:97` | `getUtf8Length` | Callable `getUtf8Length` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:112` | `isSafeArgValue` | Callable `isSafeArgValue` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:150` | `hasNonNegativeNumber` | Callable `hasNonNegativeNumber` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/api/validator.js:167` | `validateArgs` | Callable `validateArgs` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/beacon.js:31` | `sendSegment` | Callable `sendSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:38` | `submitForm` | Callable `submitForm` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:61` | `getFocusableElement` | Callable `getFocusableElement` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:74` | `restoreFocus` | Callable `restoreFocus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:93` | `focusModal` | Callable `focusModal` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:115` | `normaliseText` | Callable `normaliseText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:126` | `resolveString` | Callable `resolveString` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:151` | `showInlineFallback` | Callable `showInlineFallback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:177` | `showModalConfirm` | Callable `showModalConfirm` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/confirm.js:238` | `attachToForms` | Callable `attachToForms` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/debug.js:21` | `log` | Callable `log` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:21` | `create` | Callable `create` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:35` | `normaliseEventName` | Callable `normaliseEventName` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:51` | `on` | Callable `on` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:57` | `removeHandler` | Callable `removeHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:85` | `off` | Callable `off` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:103` | `emit` | Callable `emit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:135` | `once` | Callable `once` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:136` | `unsubscribe` | Callable `unsubscribe` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:137` | `wrapped` | Callable `wrapped` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:151` | `count` | Callable `count` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:164` | `clear` | Callable `clear` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:176` | `ensure` | Callable `ensure` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/events.js:194` | `emit` | Callable `emit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:29` | `uuid` | Callable `uuid` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:43` | `getIntervalBarColor` | Callable `getIntervalBarColor` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:54` | `parseIntervals` | Callable `parseIntervals` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:65` | `updateIntervalBar` | Callable `updateIntervalBar` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:81` | `showResumeNotice` | Callable `showResumeNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:90` | `configureStatus` | Callable `configureStatus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:102` | `showStatusMessage` | Callable `showStatusMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:114` | `showForwardSeekPolicyNotice` | Callable AMD nominato `showForwardSeekPolicyNotice`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/player.js:136` | `showBlockedForwardSeekNotice` | Callable AMD nominato `showBlockedForwardSeekNotice`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/player.js:156` | `showErrorStatusMessage` | Callable `showErrorStatusMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:166` | `announceStatusMessage` | Callable `announceStatusMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:181` | `onFirstPlay` | Callable `onFirstPlay` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:197` | `installNoteHandler` | Callable `installNoteHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:206` | `installBookmarkHandler` | Callable `installBookmarkHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:219` | `removePoster` | Callable `removePoster` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player.js:229` | `getPlayerShell` | Callable `getPlayerShell` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/acknowledgement.js:20` | `observe` | Salva il segmento attivo alla durata configurata. |
| `amd/src/core/player/acknowledgement.js:49` | `confirmCoverage` | Abilita la conferma quando la visione salvata raggiunge la durata configurata. |
| `amd/src/core/player/acknowledgement.js:79` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/acknowledgement.js:88` | `enable` | Abilita i controlli del modulo di presa visione. |
| `amd/src/core/player/bookmarks.js:10` | `resolveBookmarkTime` | Callable `resolveBookmarkTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:19` | `appendRow` | Callable `appendRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:77` | `installHandler` | Callable `installHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:101` | `ajax` | Callable `ajax` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:109` | `restore` | Callable `restore` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:117` | `saveHandler` | Callable `saveHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:171` | `listHandler` | Callable `listHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/bookmarks.js:218` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:27` | `randomInteger` | Callable `randomInteger` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:44` | `create` | Callable `create` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:76` | `currentTime` | Callable `currentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:99` | `record` | Callable `record` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:121` | `clearRandomTimer` | Callable `clearRandomTimer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:129` | `clearBlurTimer` | Callable `clearBlurTimer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:141` | `showMessage` | Callable `showMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:153` | `pausePlayback` | Callable `pausePlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:171` | `clearDeadline` | Annulla la scadenza per la perdita di focus. |
| `amd/src/core/player/focus_guard.js:179` | `hasDocumentFocus` | Verifica il focus del documento e dei frame incorporati. |
| `amd/src/core/player/focus_guard.js:188` | `suspend` | Chiude il segmento visto e mette in pausa il player. |
| `amd/src/core/player/focus_guard.js:242` | `startDeadline` | Avvia la tolleranza configurata. |
| `amd/src/core/player/focus_guard.js:255` | `checkStrictFocus` | Verifica la perdita prolungata di focus durante la riproduzione. |
| `amd/src/core/player/focus_guard.js:285` | `mayAnnounceEnd` | Verifica la copertura finale salvata prima di abilitare la conferma. |
| `amd/src/core/player/focus_guard.js:291` | `scheduleRandomPause` | Callable `scheduleRandomPause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:315` | `noteAction` | Callable `noteAction` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:329` | `setPlaying` | Callable `setPlaying` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:365` | `noteProgress` | Callable `noteProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:387` | `applyPictureInPicturePolicy` | Callable `applyPictureInPicturePolicy` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:418` | `onVisibilityChange` | Callable `onVisibilityChange` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:437` | `onWindowFocus` | Callable `onWindowFocus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:442` | `onWindowBlur` | Callable `onWindowBlur` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:474` | `onShellInteraction` | Callable `onShellInteraction` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/focus_guard.js:499` | `destroy` | Callable `destroy` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/forum.js:19` | `resolveForumTime` | Callable AMD nominato `resolveForumTime`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/player/forum.js:34` | `install` | Callable `install` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/forum.js:43` | `setBusy` | Callable `setBusy` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/forum.js:47` | `handler` | Callable `handler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/forum.js:87` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/intervalbar.js:22` | `getColor` | Callable `getColor` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/intervalbar.js:33` | `parse` | Callable `parse` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/intervalbar.js:55` | `updateTextAlternative` | Callable `updateTextAlternative` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/intervalbar.js:88` | `drawIntervals` | Callable `drawIntervals` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/intervalbar.js:119` | `update` | Callable `update` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:28` | `getRemainingChars` | Callable `getRemainingChars` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:44` | `updateCharCounter` | Callable `updateCharCounter` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:63` | `setButtonState` | Callable `setButtonState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:83` | `resolveNoteTime` | Callable `resolveNoteTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:105` | `installHandler` | Callable `installHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:130` | `ajax` | Callable `ajax` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:139` | `restoreSaveButtonState` | Callable `restoreSaveButtonState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:150` | `showResponseWarnings` | Callable `showResponseWarnings` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:161` | `announceLimitedNotes` | Callable `announceLimitedNotes` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:169` | `announceCharThreshold` | Callable `announceCharThreshold` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:200` | `setLocalButtonState` | Callable `setLocalButtonState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:206` | `playStateHandler` | Callable `playStateHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:209` | `cleanupNoteHandler` | Callable `cleanupNoteHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:225` | `saveClickHandler` | Callable `saveClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:294` | `noteListClickHandler` | Callable `noteListClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes.js:336` | `textareaInputHandler` | Callable `textareaInputHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes/row.js:19` | `appendRow` | Callable `appendRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes/toggle.js:19` | `install` | Callable `install` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes/toggle.js:34` | `setCollapsed` | Callable `setCollapsed` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes/toggle.js:45` | `toggleClickHandler` | Callable `toggleClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/notes/toggle.js:49` | `cleanupToggleHandler` | Callable `cleanupToggleHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/poster.js:16` | `onFirstPlay` | Callable `onFirstPlay` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/poster.js:30` | `remove` | Callable `remove` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/progress.js:25` | `clampSegmentTimes` | Callable `clampSegmentTimes` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/progress.js:35` | `normaliseSaveReason` | Callable `normaliseSaveReason` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/progress.js:49` | `saveCurrentProgress` | Callable `saveCurrentProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/progress.js:64` | `sendBeaconSegment` | Callable `sendBeaconSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/reactions.js:21` | `announceAvailability` | Callable `announceAvailability` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/reactions.js:31` | `announceUnavailable` | Callable `announceUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/resume.js:16` | `showNotice` | Callable `showNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/resume.js:59` | `remember` | Salva l’ultima posizione di riproduzione dello studente. |
| `amd/src/core/player/resume.js:78` | `resolve` | Determina l’ultima posizione di ripresa consentita. |
| `amd/src/core/player/status.js:21` | `getShell` | Callable `getShell` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/status.js:34` | `configure` | Callable `configure` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/status.js:46` | `showMessage` | Callable `showMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/status.js:56` | `showPolicyMessage` | Callable AMD nominato `showPolicyMessage`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/player/status.js:72` | `showErrorMessage` | Callable `showErrorMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/status.js:90` | `announce` | Callable `announce` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:21` | `stripCueMarkup` | Callable `stripCueMarkup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:41` | `vttTime` | Callable `vttTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:64` | `parseVtt` | Callable `parseVtt` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:109` | `countLabel` | Callable `countLabel` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:119` | `create` | Callable `create` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:145` | `announce` | Callable `announce` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:166` | `navigate` | Callable `navigate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:184` | `preferredTrackIndex` | Callable `preferredTrackIndex` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:205` | `buildTranscriptControls` | Callable `buildTranscriptControls` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:257` | `filterTranscript` | Callable `filterTranscript` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:277` | `renderTranscript` | Callable `renderTranscript` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:314` | `showTranscriptUnavailable` | Callable `showTranscriptUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:331` | `loadTranscript` | Callable `loadTranscript` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:356` | `renderChapters` | Callable `renderChapters` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:389` | `showChaptersUnavailable` | Callable `showChaptersUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:404` | `loadChapters` | Callable `loadChapters` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:433` | `update` | Callable `update` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:487` | `poll` | Callable `poll` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/player/timed_text.js:504` | `destroy` | Callable `destroy` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:21` | `pickNumber` | Callable `pickNumber` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:44` | `formatPercent` | Callable `formatPercent` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:54` | `updatePercentText` | Callable `updatePercentText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:75` | `monotonicPercent` | Callable AMD nominato `monotonicPercent`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/progress.js:92` | `updateFallbackProgress` | Callable `updateFallbackProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:119` | `updateProgress` | Callable `updateProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:203` | `buildLiveSnapshot` | Callable `buildLiveSnapshot` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/progress.js:259` | `updateLiveProgress` | Callable `updateLiveProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:27` | `createState` | Callable `createState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:50` | `getStatusRegion` | Callable `getStatusRegion` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:69` | `announceStatus` | Callable `announceStatus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:101` | `announceAvailability` | Callable `announceAvailability` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:148` | `announceUnavailable` | Callable `announceUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/reactions.js:189` | `setButtons` | Callable `setButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/segment.js:25` | `finiteSeconds` | Callable `finiteSeconds` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/segment.js:36` | `normaliseSaveReason` | Callable `normaliseSaveReason` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/segment.js:52` | `clampSegmentTimes` | Callable `clampSegmentTimes` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/segment.js:75` | `calculateInteractionEnd` | Callable `calculateInteractionEnd` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/session.js:22` | `uuid` | Callable `uuid` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/state.js:21` | `create` | Callable `create` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:41` | `getState` | Callable `getState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:58` | `clampTimeout` | Callable `clampTimeout` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:71` | `configure` | Callable `configure` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:89` | `normaliseMessage` | Callable `normaliseMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:104` | `getLiveRegion` | Callable `getLiveRegion` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:133` | `remove` | Callable `remove` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:148` | `getContainer` | Callable `getContainer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:158` | `normaliseDismissLabel` | Callable `normaliseDismissLabel` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:170` | `normaliseTimeout` | Callable `normaliseTimeout` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:197` | `announce` | Callable `announce` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:228` | `clear` | Callable `clear` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/status.js:261` | `showPolicy` | Callable AMD nominato `showPolicy`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/status.js:306` | `show` | Callable `show` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:117` | `saveHeartbeatIfDue` | Callable `saveHeartbeatIfDue` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:127` | `runHeartbeat` | Callable `runHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:137` | `sendUnloadBeacon` | Callable `sendUnloadBeacon` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:147` | `installLifecycleHandlers` | Callable `installLifecycleHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:159` | `uninstallLifecycleHandlers` | Callable `uninstallLifecycleHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker.js:174` | `cancelPendingRequests` | Callable `cancelPendingRequests` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:19` | `on` | Callable `on` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:31` | `once` | Callable `once` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:42` | `off` | Callable `off` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:55` | `count` | Callable `count` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:67` | `clear` | Callable `clear` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/events.js:80` | `emit` | Callable `emit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:29` | `safeBooleanCallback` | Callable `safeBooleanCallback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:47` | `resetHeartbeat` | Callable `resetHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:62` | `captureHeartbeatSegment` | Callable `captureHeartbeatSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:79` | `normaliseHeartbeatInterval` | Callable `normaliseHeartbeatInterval` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:93` | `pollInterval` | Callable `pollInterval` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:110` | `startPolling` | Callable `startPolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:126` | `stopPolling` | Callable `stopPolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:144` | `shouldSaveHeartbeat` | Callable `shouldSaveHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:161` | `reopenAfterHeartbeat` | Callable `reopenAfterHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:180` | `saveHeartbeatIfDue` | Callable `saveHeartbeatIfDue` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:247` | `runHeartbeat` | Callable `runHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:250` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:253` | `shouldSkip` | Callable `shouldSkip` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/heartbeat.js:273` | `clearHeartbeatRunning` | Callable `clearHeartbeatRunning` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:23` | `runAfterStop` | Callable `runAfterStop` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:39` | `sendUnloadBeacon` | Callable `sendUnloadBeacon` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:42` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:90` | `closeThenStop` | Callable `closeThenStop` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:133` | `installLifecycleHandlers` | Callable `installLifecycleHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:147` | `stopPolling` | Callable `stopPolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:152` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:157` | `onVisibilityChange` | Callable `onVisibilityChange` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:170` | `onPageHide` | Callable `onPageHide` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:175` | `onBeforeUnload` | Callable `onBeforeUnload` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/lifecycle.js:209` | `uninstallLifecycleHandlers` | Callable `uninstallLifecycleHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:34` | `openSegment` | Callable `openSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:63` | `closeSegment` | Callable `closeSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:98` | `enqueueSegmentSave` | Callable `enqueueSegmentSave` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:121` | `isPlayerAvailable` | Callable `isPlayerAvailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:138` | `closeAndSaveSegment` | Callable `closeAndSaveSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:188` | `saveOpenSegmentSnapshot` | Callable AMD nominato `saveOpenSegmentSnapshot`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/core/tracker/segment.js:228` | `reopenAfterInteractionSave` | Callable `reopenAfterInteractionSave` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/segment.js:246` | `saveCurrentProgress` | Callable `saveCurrentProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:17` | `normaliseTime` | Callable `normaliseTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:65` | `normaliseTrackerState` | Callable `normaliseTrackerState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:83` | `isKnownTrackerState` | Callable `isKnownTrackerState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:99` | `getTrackerState` | Callable `getTrackerState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:112` | `getTransitionToken` | Callable `getTransitionToken` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:123` | `isTransitionCurrent` | Callable `isTransitionCurrent` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:134` | `canTransition` | Callable `canTransition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:152` | `applyTrackerStateFlags` | Callable `applyTrackerStateFlags` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:185` | `setTrackerState` | Callable `setTrackerState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:215` | `markIdle` | Callable `markIdle` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:226` | `markPlaying` | Callable `markPlaying` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:237` | `markPaused` | Callable `markPaused` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:248` | `markSeeking` | Callable `markSeeking` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:259` | `markEnded` | Callable `markEnded` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:270` | `markDestroyed` | Callable `markDestroyed` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/state.js:281` | `segmentCursor` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/core/tracker/state.js:302` | `advanceCursor` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/core/tracker/time.js:26` | `syncTime` | Callable `syncTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:49` | `resolveCurrentTime` | Callable `resolveCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:68` | `markProgrammaticSeek` | Callable `markProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:83` | `consumeProgrammaticSeek` | Callable `consumeProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:113` | `resolveSeek` | Callable `resolveSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:151` | `blockSeek` | Callable `blockSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:180` | `clearSeekBlock` | Callable `clearSeekBlock` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/tracker/time.js:206` | `shouldStopReplay` | Callable `shouldStopReplay` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/ui.js:22` | `setReactionButtons` | Callable `setReactionButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/ui.js:45` | `isSafeIconSrc` | Callable `isSafeIconSrc` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/ui.js:80` | `isSafeIconClass` | Callable `isSafeIconClass` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/ui.js:107` | `appendIconSafe` | Callable `appendIconSafe` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/ui.js:162` | `notifyVideoEnded` | Callable `notifyVideoEnded` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:24` | `safeInt` | Callable `safeInt` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:35` | `pad` | Callable `pad` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:46` | `formatSeconds` | Callable `formatSeconds` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:84` | `decodeHtmlEntitiesOnce` | Callable `decodeHtmlEntitiesOnce` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:102` | `decodeHtmlEntitiesForValidation` | Callable `decodeHtmlEntitiesForValidation` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:116` | `validateWebVttText` | Callable `validateWebVttText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:160` | `validateTextResponse` | Callable `validateTextResponse` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:200` | `isSafeFetchUrl` | Callable `isSafeFetchUrl` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:227` | `isSafeBeaconUrl` | Callable `isSafeBeaconUrl` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:255` | `fetchTextWithTimeout` | Callable `fetchTextWithTimeout` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:335` | `sessionSet` | Callable `sessionSet` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/core/utils.js:354` | `sessionGet` | Callable `sessionGet` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:37` | `normaliseDuration` | Callable `normaliseDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:46` | `formatDuration` | Callable `formatDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:50` | `formatHumanDuration` | Formatta la durata autorevole come `HH:MM:SS` nel form attività. |
| `amd/src/form/duration.js:61` | `setHumanDuration` | Aggiorna lo stato accessibile della durata leggibile. |
| `amd/src/form/duration.js:67` | `renderMessage` | Callable `renderMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:71` | `exceedsDuration` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:77` | `setStatus` | Callable `setStatus` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:87` | `parseHttpsUrl` | Callable `parseHttpsUrl` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:96` | `extractYouTubeId` | Callable `extractYouTubeId` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:117` | `extractVimeoSource` | Callable `extractVimeoSource` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:145` | `getProbeHost` | Callable `getProbeHost` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:165` | `loadYouTubeApi` | Callable `loadYouTubeApi` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:179` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:193` | `fail` | Callable AMD nominato `fail`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/form/duration.js:201` | `ready` | Callable `ready` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:209` | `handler` | Callable AMD nominato `handler`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/form/duration.js:224` | `onerror` | Callable AMD nominato `onerror`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/form/duration.js:236` | `detectYouTubeDuration` | Callable `detectYouTubeDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:247` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:262` | `finish` | Callable `finish` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:290` | `onReady` | Callable `onReady` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:303` | `onError` | Callable `onError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:323` | `forgetRequireModule` | Callable AMD nominato `forgetRequireModule`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/form/duration.js:333` | `loadVimeoApi` | Callable `loadVimeoApi` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:369` | `detectVimeoDuration` | Callable `detectVimeoDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:386` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:418` | `findLocalFileUrl` | Callable `findLocalFileUrl` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:435` | `detectLocalDuration` | Callable `detectLocalDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:445` | `cleanup` | Callable `cleanup` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:452` | `finish` | Callable `finish` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:489` | `resolveSource` | Callable `resolveSource` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:496` | `detect` | Callable `detect` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:506` | `detect` | Callable `detect` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:516` | `detect` | Callable `detect` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:524` | `getElements` | Callable `getElements` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:541` | `install` | Callable `install` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:559` | `schedule` | Callable `schedule` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:564` | `clearProbe` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:569` | `matches` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:575` | `showResult` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:587` | `detect` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:630` | `release` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:635` | `focusDuration` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:639` | `resume` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `amd/src/form/duration.js:728` | `run` | Callable `run` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:741` | `sourceChanged` | Callable `sourceChanged` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/form/duration.js:786` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:57` | `resolveConfig` | Callable `resolveConfig` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:68` | `uuid` | Callable `uuid` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:72` | `safeNumber` | Callable `safeNumber` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:77` | `getMaxWatchedFromIntervals` | Callable `getMaxWatchedFromIntervals` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:99` | `resolveResumePosition` | Callable AMD nominato `resolveResumePosition`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/html5_player.js:103` | `markAllowedForwardTime` | Callable `markAllowedForwardTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:107` | `getAllowedForwardLimit` | Callable `getAllowedForwardLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:112` | `normaliseControls` | Callable `normaliseControls` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:131` | `getConfiguredMaxPlaybackRate` | Callable `getConfiguredMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:142` | `getPlaybackRatePenalty` | Callable `getPlaybackRatePenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:150` | `getNaturalPlaybackTolerance` | Callable `getNaturalPlaybackTolerance` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:158` | `setSpeedButtonState` | Callable `setSpeedButtonState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:168` | `writePlaybackRate` | Callable `writePlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:179` | `enforceMaxPlaybackRate` | Callable `enforceMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:197` | `getBlockedSeekPlaybackRate` | Callable `getBlockedSeekPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:206` | `applyBlockedSeekPenalty` | Callable `applyBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:210` | `retryBlockedSeekPenalty` | Callable `retryBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:223` | `markHTML5PlaybackObserved` | Callable `markHTML5PlaybackObserved` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:227` | `resolveHTML5SeekWasPlaying` | Callable `resolveHTML5SeekWasPlaying` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:232` | `playHTML5AfterSeek` | Callable `playHTML5AfterSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:237` | `attempt` | Callable `attempt` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:281` | `scheduleBlockedSeekResume` | Callable `scheduleBlockedSeekResume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:293` | `finishProgrammaticSeek` | Callable `finishProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:306` | `scheduleProgrammaticSeekFallback` | Callable `scheduleProgrammaticSeekFallback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:317` | `rotatePlayingSegmentForSeek` | Callable AMD nominato `rotatePlayingSegmentForSeek`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/html5_player.js:330` | `startProgrammaticSeek` | Callable `startProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:338` | `blockForwardSeek` | Callable `blockForwardSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:383` | `saveSegment` | Callable `saveSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:398` | `hasMedia` | Callable `hasMedia` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:405` | `saveCurrentProgress` | Callable `saveCurrentProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:415` | `updateProgress` | Callable `updateProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:426` | `resolveReactionTime` | Callable `resolveReactionTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:435` | `isDefinitiveReactionFailure` | Callable `isDefinitiveReactionFailure` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:449` | `removeReactionRow` | Callable `removeReactionRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:457` | `startSegment` | Callable `startSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:476` | `closeSegment` | Callable `closeSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:484` | `startHeartbeat` | Callable `startHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:492` | `getCurrentTime` | Callable `getCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:496` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:499` | `shouldSkip` | Callable `shouldSkip` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:507` | `stopHeartbeat` | Callable `stopHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:511` | `showResumeNotice` | Callable `showResumeNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:524` | `replayHTML5Fragment` | Callable `replayHTML5Fragment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:539` | `installGlobalListeners` | Callable `installGlobalListeners` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:543` | `onVisible` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/html5_player.js:560` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:561` | `sendBeacon` | Callable `sendBeacon` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:564` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:566` | `sendSegment` | Callable `sendSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:576` | `handleReplayClick` | Callable `handleReplayClick` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:600` | `buildPlayer` | Callable `buildPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:690` | `formatElapsedTime` | Callable `formatElapsedTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:706` | `updateElapsedDisplays` | Callable `updateElapsedDisplays` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:717` | `buildControlBar` | Callable `buildControlBar` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:943` | `updatePipPressed` | Callable `updatePipPressed` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:953` | `cleanupPipHandler` | Callable `cleanupPipHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:971` | `updateFullscreenPressed` | Callable `updateFullscreenPressed` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:974` | `cleanupFullscreenHandler` | Callable `cleanupFullscreenHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1090` | `makeBtn` | Callable `makeBtn` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1103` | `attachTrackingEvents` | Callable `attachTrackingEvents` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1258` | `setReactionButtons` | Callable `setReactionButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1263` | `announceReactionUnavailable` | Callable `announceReactionUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1271` | `installReactionHandler` | Callable `installReactionHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1275` | `appendReactionRow` | Callable `appendReactionRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1345` | `reactionKeydownHandler` | Callable `reactionKeydownHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1354` | `reactionClickHandler` | Callable `reactionClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1488` | `cleanupReactionRootHandlers` | Callable `cleanupReactionRootHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1504` | `getCurrentVideoTime` | Callable `getCurrentVideoTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1515` | `getInteractionVideoTime` | Callable AMD nominato `getInteractionVideoTime`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/html5_player.js:1531` | `initialiseFocusGuard` | Callable `initialiseFocusGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1537` | `rewind` | Riporta il player al punto di ripresa dopo la pausa. |
| `amd/src/html5_player.js:1541` | `pause` | Callable `pause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1544` | `showMessage` | Callable `showMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1553` | `installNotesToggle` | Callable `installNotesToggle` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1562` | `installNoteHandler` | Callable `installNoteHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1577` | `installBookmarkHandler` | Callable `installBookmarkHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1595` | `navigateTimedText` | Callable `navigateTimedText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1616` | `installPosterHandler` | Callable `installPosterHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1620` | `removePoster` | Callable `removePoster` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1625` | `posterClickHandler` | Callable `posterClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1640` | `_posterPlayListener` | Callable AMD nominato `_posterPlayListener`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/html5_player.js:1645` | `_posterCleanup` | Callable AMD nominato `_posterCleanup`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/html5_player.js:1663` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/html5_player.js:1699` | `getDuration` | Callable `getDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:43` | `resolveConfig` | Callable `resolveConfig` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:54` | `uuid` | Callable `uuid` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:58` | `loadApi` | Callable `loadApi` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:64` | `onYouTubeIframeAPIReady` | Callable AMD nominato `onYouTubeIframeAPIReady`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/player.js:76` | `updateProgress` | Callable `updateProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:87` | `resolveReactionTime` | Callable `resolveReactionTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:103` | `updateIntervalBar` | Callable `updateIntervalBar` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:107` | `updateLiveIntervalBar` | Callable `updateLiveIntervalBar` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:111` | `markAllowedForwardTime` | Callable `markAllowedForwardTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:116` | `getAllowedForwardLimit` | Callable `getAllowedForwardLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:120` | `isForwardTargetAlreadyWatched` | Callable `isForwardTargetAlreadyWatched` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:125` | `isNormalForwardPlayback` | Callable `isNormalForwardPlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:137` | `isForwardSeekRecoveryPlayback` | Callable `isForwardSeekRecoveryPlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:142` | `resetForwardSeekRecovery` | Callable `resetForwardSeekRecovery` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:154` | `getMaxWatchedFromIntervals` | Callable `getMaxWatchedFromIntervals` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:177` | `rememberResumePosition` | Callable `rememberResumePosition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:181` | `resolveResumePosition` | Callable `resolveResumePosition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:185` | `initialiseKnownProgress` | Callable `initialiseKnownProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:196` | `getBlockedSeekPlaybackRate` | Callable `getBlockedSeekPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:205` | `blockForwardSeek` | Callable `blockForwardSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:240` | `saveSegment` | Callable `saveSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:255` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:259` | `saveCurrentProgress` | Callable `saveCurrentProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:269` | `closeCurrentSegment` | Callable `closeCurrentSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:276` | `getConfiguredMaxPlaybackRate` | Callable `getConfiguredMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:290` | `getPlaybackRatePenalty` | Callable `getPlaybackRatePenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:298` | `writePlaybackRate` | Callable `writePlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:319` | `applyBlockedSeekPenalty` | Callable `applyBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:323` | `retryBlockedSeekPenalty` | Callable `retryBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:334` | `enforceMaxPlaybackRate` | Callable `enforceMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:364` | `installPlaybackRateGuard` | Callable `installPlaybackRateGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:375` | `cleanupPlaybackRateGuard` | Callable `cleanupPlaybackRateGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:382` | `startCurrentSegment` | Callable `startCurrentSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:255` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:404` | `shouldSkip` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/player.js:412` | `setReactionButtons` | Callable `setReactionButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:417` | `announceReactionUnavailable` | Callable `announceReactionUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:421` | `seekProgrammatically` | Callable AMD nominato `seekProgrammatically`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/player.js:442` | `replayFragment` | Callable `replayFragment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:455` | `handleSeekByPolling` | Callable `handleSeekByPolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:584` | `onPlayerStateChange` | Callable `onPlayerStateChange` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:640` | `showResumeNotice` | Callable `showResumeNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:647` | `installGlobalListeners` | Callable `installGlobalListeners` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:651` | `onVisible` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/player.js:669` | `onHidden` | Callable `onHidden` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:255` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:673` | `sendBeacon` | Callable `sendBeacon` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:255` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:678` | `sendSegment` | Callable `sendSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:694` | `reactionKeydownHandler` | Callable `reactionKeydownHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:703` | `reactionClickHandler` | Callable `reactionClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:830` | `cleanupReactionRootHandlers` | Callable `cleanupReactionRootHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:849` | `appendReactionRow` | Callable `appendReactionRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:925` | `buildPlayer` | Callable `buildPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:953` | `onReady` | Callable `onReady` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:985` | `onPlaybackRateChange` | Callable `onPlaybackRateChange` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:988` | `onAutoplayBlocked` | Callable `onAutoplayBlocked` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1002` | `removeNotice` | Callable `removeNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1020` | `onError` | Callable `onError` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1036` | `buildYouTubeSkipButtons` | Callable `buildYouTubeSkipButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1108` | `getCurrentVideoTime` | Callable `getCurrentVideoTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1119` | `getInteractionVideoTime` | Callable AMD nominato `getInteractionVideoTime`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/player.js:1135` | `initialiseFocusGuard` | Callable `initialiseFocusGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1141` | `rewind` | Riporta il player al punto di ripresa dopo la pausa. |
| `amd/src/player.js:1145` | `pause` | Callable `pause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1148` | `showMessage` | Callable `showMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1165` | `installReactionHandler` | Callable `installReactionHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1174` | `installNotesToggle` | Callable `installNotesToggle` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1183` | `installNoteHandler` | Callable `installNoteHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1198` | `installBookmarkHandler` | Callable `installBookmarkHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1216` | `navigateTimedText` | Callable `navigateTimedText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1238` | `installPosterHandler` | Callable `installPosterHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1242` | `removePoster` | Callable `removePoster` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1247` | `posterClickHandler` | Callable `posterClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1264` | `_posterPlayListener` | Callable AMD nominato `_posterPlayListener`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/player.js:1269` | `_posterCleanup` | Callable AMD nominato `_posterCleanup`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/player.js:1285` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/player.js:1323` | `getDuration` | Callable `getDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:29` | `cssEscape` | Callable `cssEscape` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:36` | `queryByName` | Callable `queryByName` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:43` | `findPicker` | Callable `findPicker` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:47` | `findTargetInput` | Callable `findTargetInput` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:56` | `findTypeSelect` | Callable `findTypeSelect` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:61` | `renderPreview` | Callable `renderPreview` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:89` | `updateChoiceState` | Callable `updateChoiceState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:107` | `filterDialog` | Callable `filterDialog` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:149` | `closePicker` | Callable `closePicker` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:163` | `openPicker` | Callable `openPicker` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:184` | `attachIconPickers` | Callable `attachIconPickers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:266` | `installHtml5SourceVisibility` | Callable `installHtml5SourceVisibility` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:284` | `update` | Callable `update` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/presets.js:304` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/report.js:37` | `attachConfirm` | Callable `attachConfirm` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/report.js:55` | `initialiseExportFormat` | Callable `initialiseExportFormat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/report.js:61` | `update` | Callable `update` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/report.js:80` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:57` | `resolveConfig` | Callable `resolveConfig` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:68` | `uuid` | Callable `uuid` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:73` | `saveSegment` | Callable `saveSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:88` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:92` | `saveCurrentProgress` | Callable `saveCurrentProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:102` | `updateProgress` | Callable `updateProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:113` | `resolveReactionTime` | Callable `resolveReactionTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:122` | `updateLiveIntervalBar` | Callable `updateLiveIntervalBar` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:126` | `markAllowedForwardTime` | Callable `markAllowedForwardTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:131` | `getAllowedForwardLimit` | Callable `getAllowedForwardLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:135` | `getBlockedForwardGuardLimit` | Callable `getBlockedForwardGuardLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:145` | `getBlockedForwardRecoveryLimit` | Callable `getBlockedForwardRecoveryLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:159` | `isBlockedForwardRecoveryPlayback` | Callable `isBlockedForwardRecoveryPlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:164` | `isVimeoForwardTimeBlocked` | Callable `isVimeoForwardTimeBlocked` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:170` | `markVimeoProgrammaticSeek` | Callable `markVimeoProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:176` | `clearVimeoProgrammaticSeekTarget` | Callable `clearVimeoProgrammaticSeekTarget` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:181` | `consumeVimeoProgrammaticSeek` | Callable `consumeVimeoProgrammaticSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:196` | `isNormalForwardPlayback` | Callable `isNormalForwardPlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:208` | `isForwardSeekRecoveryPlayback` | Callable `isForwardSeekRecoveryPlayback` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:213` | `resetForwardSeekRecovery` | Callable `resetForwardSeekRecovery` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:227` | `getMaxWatchedFromIntervals` | Callable `getMaxWatchedFromIntervals` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:249` | `isVimeoBackwardSeekAllowed` | Callable `isVimeoBackwardSeekAllowed` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:255` | `isReplaySeekActive` | Callable `isReplaySeekActive` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:259` | `getRecentVimeoUserSeek` | Callable `getRecentVimeoUserSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:268` | `clearRecentVimeoUserSeek` | Callable `clearRecentVimeoUserSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:272` | `markVimeoPlaybackObserved` | Callable `markVimeoPlaybackObserved` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:276` | `resolveVimeoSeekWasPlaying` | Callable `resolveVimeoSeekWasPlaying` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:283` | `rememberVimeoUserSeek` | Callable `rememberVimeoUserSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:298` | `clearBlockedSeekRecoveryTimers` | Callable AMD nominato `clearBlockedSeekRecoveryTimers`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:307` | `nextBlockedSeekRecoveryId` | Callable AMD nominato `nextBlockedSeekRecoveryId`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:314` | `isBlockedSeekRecoveryCurrent` | Callable AMD nominato `isBlockedSeekRecoveryCurrent`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:318` | `scheduleBlockedSeekRecoveryTimer` | Callable AMD nominato `scheduleBlockedSeekRecoveryTimer`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:336` | `clearBlockedSeekResumeState` | Callable `clearBlockedSeekResumeState` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:346` | `clearBlockedSeekResumeRequest` | Callable `clearBlockedSeekResumeRequest` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:366` | `playVimeoAfterSeek` | Callable `playVimeoAfterSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:379` | `recoveryIsCurrent` | Callable AMD nominato `recoveryIsCurrent`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:383` | `attemptIsCurrent` | Callable AMD nominato `attemptIsCurrent`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:387` | `complete` | Callable `complete` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:407` | `attempt` | Callable `attempt` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:532` | `ensureVimeoRuntimePlaying` | Callable `ensureVimeoRuntimePlaying` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:569` | `rememberResumePosition` | Callable `rememberResumePosition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:573` | `resolveResumePosition` | Callable `resolveResumePosition` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:577` | `startVimeoRuntimePolling` | Callable `startVimeoRuntimePolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:585` | `stopVimeoRuntimePolling` | Callable `stopVimeoRuntimePolling` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:593` | `readVimeoValue` | Callable `readVimeoValue` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:603` | `pauseRuntimeSegment` | Callable `pauseRuntimeSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:613` | `pollVimeoRuntime` | Callable `pollVimeoRuntime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:648` | `getCurrentTime` | Callable `getCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:88` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:664` | `handleVimeoTime` | Callable `handleVimeoTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:754` | `initialiseKnownProgress` | Callable `initialiseKnownProgress` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:765` | `resumeBlockedSeekIfPaused` | Callable AMD nominato `resumeBlockedSeekIfPaused`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:784` | `scheduleBlockedSeekResume` | Callable `scheduleBlockedSeekResume` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:809` | `recoverBlockedSeek` | Callable `recoverBlockedSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:826` | `finish` | Callable `finish` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:880` | `getBlockedSeekPlaybackRate` | Callable `getBlockedSeekPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:889` | `persistBlockedSeekFrontier` | Callable AMD nominato `persistBlockedSeekFrontier`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:896` | `blockForwardSeek` | Callable `blockForwardSeek` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:924` | `getConfiguredMaxPlaybackRate` | Callable `getConfiguredMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:935` | `getPlaybackRatePenalty` | Callable `getPlaybackRatePenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:943` | `applyBlockedSeekPenalty` | Callable `applyBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:947` | `retryBlockedSeekPenalty` | Callable `retryBlockedSeekPenalty` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:965` | `writePlaybackRate` | Callable `writePlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:979` | `retryPlaybackRateLimit` | Callable `retryPlaybackRateLimit` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:994` | `enforcePlaybackRateValue` | Callable `enforcePlaybackRateValue` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1014` | `enforceMaxPlaybackRate` | Callable `enforceMaxPlaybackRate` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1026` | `installPlaybackRateGuard` | Callable `installPlaybackRateGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1035` | `cleanupPlaybackRateGuard` | Callable `cleanupPlaybackRateGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1044` | `startSegment` | Callable `startSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1058` | `closeSegment` | Callable `closeSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1066` | `startHeartbeat` | Callable `startHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1070` | `getCurrentTime` | Callable `getCurrentTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:88` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1086` | `stopHeartbeat` | Callable `stopHeartbeat` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1096` | `showResumeNotice` | Callable `showResumeNotice` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1100` | `installGlobalListeners` | Callable `installGlobalListeners` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1100` | `onVisible` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `amd/src/vimeo_player.js:1126` | `onHidden` | Callable `onHidden` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:88` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1130` | `sendBeacon` | Callable `sendBeacon` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:88` | `hasPlayer` | Callable `hasPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1134` | `sendSegment` | Callable `sendSegment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1148` | `forgetRequireModule` | Callable AMD nominato `forgetRequireModule`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:1158` | `loadVimeoSDK` | Callable `loadVimeoSDK` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1194` | `showVimeoSdkError` | Callable AMD nominato `showVimeoSdkError`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:1214` | `resolveVimeoSource` | Callable `resolveVimeoSource` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1249` | `buildVimeoIframe` | Callable `buildVimeoIframe` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1288` | `replayVimeoFragment` | Callable `replayVimeoFragment` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1332` | `buildPlayer` | Callable `buildPlayer` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1652` | `handleReplayClick` | Callable `handleReplayClick` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1681` | `buildVimeoSkipButtons` | Callable `buildVimeoSkipButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1765` | `setReactionButtons` | Callable `setReactionButtons` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1770` | `announceReactionUnavailable` | Callable `announceReactionUnavailable` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1775` | `installReactionHandler` | Callable `installReactionHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1779` | `appendReactionRow` | Callable `appendReactionRow` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1840` | `reactionKeydownHandler` | Callable `reactionKeydownHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1849` | `reactionClickHandler` | Callable `reactionClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1953` | `cleanupReactionRootHandlers` | Callable `cleanupReactionRootHandlers` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1982` | `getCurrentVideoTime` | Callable `getCurrentVideoTime` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:1999` | `getInteractionVideoTime` | Callable AMD nominato `getInteractionVideoTime`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:2016` | `initialiseFocusGuard` | Callable `initialiseFocusGuard` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2013` | `rewind` | Riporta il player al punto di ripresa dopo la pausa. |
| `amd/src/vimeo_player.js:2018` | `pause` | Callable `pause` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2021` | `showMessage` | Callable `showMessage` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2039` | `installNotesToggle` | Callable `installNotesToggle` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2048` | `installNoteHandler` | Callable `installNoteHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2063` | `installBookmarkHandler` | Callable `installBookmarkHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2081` | `navigateTimedText` | Callable `navigateTimedText` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2115` | `installPosterHandler` | Callable `installPosterHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2119` | `removePoster` | Callable `removePoster` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2115` | `posterClickHandler` | Callable `posterClickHandler` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2135` | `_posterPlayListener` | Callable AMD nominato `_posterPlayListener`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:2140` | `_posterCleanup` | Callable AMD nominato `_posterCleanup`; vedere JSDoc e chiamanti per il contratto corrente. |
| `amd/src/vimeo_player.js:2158` | `init` | Callable `init` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `amd/src/vimeo_player.js:2195` | `getDuration` | Callable `getDuration` del modulo; JSDoc e chiamanti definiscono parametri ed effetti. |
| `backup/moodle2/backup_videolearningtool_activity_task.class.php:37` | `define_my_settings` | Callable PHP `define_my_settings`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/backup_videolearningtool_activity_task.class.php:43` | `define_my_steps` | Callable PHP `define_my_steps`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/backup_videolearningtool_activity_task.class.php:55` | `encode_content_links` | Callable PHP `encode_content_links`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:34` | `define_structure` | Callable PHP `define_structure`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:60` | `create_activity_element` | Crea l'elemento radice del backup attività con il contratto completo dei campi. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:91` | `add_microsoft_reference` | Export only portable target ids, independently of the user-data setting. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:109` | `create_reaction_elements` | Crea wrapper ed elemento riga delle reazioni. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:124` | `create_user_elements` | Crea wrapper ed elementi riga opzionali dei dati utente. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:155` | `attach_user_elements` | Collega gli elementi opzionali dei dati utente nell'ordine XML canonico. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:173` | `configure_sources` | Configura sorgenti attività, reazioni e dati utente conservabili con le annotazioni degli identificatori. |
| `backup/moodle2/backup_videolearningtool_stepslib.php:245` | `annotate_files` | Registra le aree file dell'attività e delle reazioni. |
| `backup/moodle2/restore_videolearningtool_activity_task.class.php:37` | `define_my_settings` | Callable PHP `define_my_settings`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_activity_task.class.php:43` | `define_my_steps` | Callable PHP `define_my_steps`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_activity_task.class.php:54` | `define_decode_contents` | Callable PHP `define_decode_contents`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_activity_task.class.php:63` | `define_decode_rules` | Callable PHP `define_decode_rules`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_activity_task.class.php:76` | `after_restore` | Callable PHP `after_restore`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:37` | `define_structure` | Callable PHP `define_structure`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:69` | `process_videolearningtool` | Callable PHP `process_videolearningtool`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:95` | `after_restore` | Resolve the optional Forum after all activity mappings exist, including configuration-only copies. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:125` | `process_videolearningtool_microsoft_identity` | Retain the resource identity while requiring a deliberate local service binding. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:137` | `process_videolearningtool_reaction` | Callable PHP `process_videolearningtool_reaction`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:168` | `process_videolearningtool_segment` | Callable PHP `process_videolearningtool_segment`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:230` | `process_videolearningtool_state` | Callable PHP `process_videolearningtool_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:242` | `process_videolearningtool_reactionevent` | Callable PHP `process_videolearningtool_reactionevent`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:312` | `restore_missing_reaction` | Crea e mappa un placeholder nascosto per una reazione omessa nella transazione di ripristino. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:348` | `process_videolearningtool_integrityevent` | Callable PHP `process_videolearningtool_integrityevent`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:390` | `process_videolearningtool_acknowledgement` | Callable PHP `process_videolearningtool_acknowledgement`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:435` | `get_restored_cmid` | Callable PHP `get_restored_cmid`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `backup/moodle2/restore_videolearningtool_stepslib.php:448` | `after_execute` | Callable PHP `after_execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_int_range.php:43` | `__construct` | Callable PHP `__construct`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_int_range.php:61` | `validate` | Callable PHP `validate`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_nonnegative_int.php:36` | `validate` | Callable PHP `validate`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_retention_days.php:38` | `write_setting` | Callable PHP `write_setting`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_retention_days.php:60` | `previous_retention_days` | Callable PHP `previous_retention_days`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_retention_days.php:71` | `unlimited_retention_is_unconfirmed` | Callable PHP `unlimited_retention_is_unconfirmed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/admin/setting_retention_days.php:82` | `record_retention_transition` | Callable PHP `record_retention_transition`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/completion/custom_completion.php:48` | `get_sort_order` | Callable PHP `get_sort_order`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/completion/custom_completion.php:62` | `get_defined_custom_rules` | Callable PHP `get_defined_custom_rules`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/completion/custom_completion.php:72` | `get_state` | Callable PHP `get_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/completion/custom_completion.php:105` | `get_custom_rule_descriptions` | Callable PHP `get_custom_rule_descriptions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/acknowledgement_confirmed.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/acknowledgement_confirmed.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/acknowledgement_confirmed.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/acknowledgement_confirmed.php:60` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/acknowledgement_confirmed.php:69` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/activity_completed.php:31` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/activity_completed.php:42` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/activity_completed.php:51` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/activity_completed.php:63` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/activity_completed.php:72` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_deleted.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_deleted.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_deleted.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_deleted.php:60` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_deleted.php:69` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:60` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:67` | `validate_data` | Callable PHP `validate_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_exported.php:79` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_saved.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_saved.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_saved.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_saved.php:60` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/bookmark_saved.php:69` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/course_module_viewed.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_deleted.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_deleted.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_deleted.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_deleted.php:60` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_deleted.php:69` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_saved.php:32` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_saved.php:43` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_saved.php:52` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_saved.php:64` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/note_saved.php:73` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:62` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:70` | `validate_data` | Callable PHP `validate_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:94` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/notes_exported.php:103` | `get_other_mapping` | Callable PHP `get_other_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_deleted.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_deleted.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_deleted.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_deleted.php:61` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_deleted.php:70` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_saved.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_saved.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_saved.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_saved.php:65` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/reaction_saved.php:74` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:61` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:68` | `validate_data` | Callable PHP `validate_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/report_exported.php:86` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/segment_saved.php:31` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/segment_saved.php:42` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/segment_saved.php:51` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/segment_saved.php:63` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/segment_saved.php:72` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:30` | `init` | Callable PHP `init`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:41` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:50` | `get_description` | Callable PHP `get_description`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:65` | `validate_data` | Callable PHP `validate_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:82` | `get_url` | Callable PHP `get_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/event/student_progress_reset.php:91` | `get_objectid_mapping` | Callable PHP `get_objectid_mapping`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_bookmark.php:43` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_bookmark.php:57` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_bookmark.php:77` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_note.php:43` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_note.php:64` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_note.php:98` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_reaction.php:44` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_reaction.php:61` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/delete_reaction.php:135` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:42` | `require_ajax_sesskey` | Callable PHP `require_ajax_sesskey`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:54` | `validate_positive_id` | Callable PHP `validate_positive_id`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:74` | `validate_session_id` | Callable PHP `validate_session_id`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:87` | `validate_request_id` | Callable PHP `validate_request_id`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:102` | `validate_end_reason` | Callable PHP `validate_end_reason`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:124` | `validate_bounded_float` | Callable PHP `validate_bounded_float`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/helper.php:137` | `load_and_validate_context` | Carica l’accesso del partecipante e richiede una sorgente abilitata per riproduzione e scritture. |
| `classes/external/helper.php:152` | `load_and_validate_participant_context` | Valida login, contesto, vista e partecipazione indipendentemente dalla sorgente; la cancellazione verifica la proprietà. |
| `classes/external/save_bookmark.php:44` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_bookmark.php:64` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_bookmark.php:123` | `normalise_label` | Normalizza e limita la lunghezza dell'etichetta privata prima della persistenza. |
| `classes/external/save_bookmark.php:147` | `require_watched_position` | Richiede evidenza di visione validata dal server, precedente o della sessione corrente. |
| `classes/external/save_bookmark.php:183` | `require_bookmark_rate_limit` | Applica il limite di dieci segnalibri in dieci secondi per utente/attività tra sessioni browser. |
| `classes/external/save_bookmark.php:208` | `insert_bookmark_record` | Salva il record segnalibro canonico normalizzato. |
| `classes/external/save_bookmark.php:249` | `trigger_bookmark_event` | Emette l'evento Moodle dedicato dopo la persistenza riuscita. |
| `classes/external/save_bookmark.php:262` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_integrity_event.php:46` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_integrity_event.php:64` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_integrity_event.php:139` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_note.php:47` | `execute_parameters` | Dichiara i parametri external stabili delle note personali temporizzate. |
| `classes/external/save_note.php:67` | `execute` | Orchestra validazione, accesso, guard nota, persistenza e warning nell'ordine di sicurezza. |
| `classes/external/save_note.php:119` | `normalise_note_text` | Converte l'input AJAX in testo semplice limitato e segnala il troncamento. |
| `classes/external/save_note.php:139` | `require_watched_position` | Richiede evidenza di visione validata dal server per il punto della nota. |
| `classes/external/save_note.php:161` | `require_note_rate_limit` | Applica cinque note ogni dieci secondi a tutte le sessioni di learner/attività. |
| `classes/external/save_note.php:189` | `insert_note_record` | Salva la riga nota canonica senza modificarne lo schema consolidato. |
| `classes/external/save_note.php:233` | `collect_warnings` | Emette `note_saved` e restituisce warning non bloccanti per evento e troncamento. |
| `classes/external/save_note.php:277` | `execute_returns` | Dichiara la risposta stabile con id evento nota e warning. |
| `classes/external/save_reaction.php:44` | `execute_parameters` | Dichiara i parametri external stabili delle reazioni standard. |
| `classes/external/save_reaction.php:64` | `execute` | Orchestra validazione, guard di sicurezza, persistenza sotto lock e post-insert nell'ordine documentato. |
| `classes/external/save_reaction.php:148` | `validate_request` | Valida e normalizza ogni valore pubblico prima del caricamento del contesto. |
| `classes/external/save_reaction.php:175` | `load_active_reaction` | Carica soltanto una definizione non eliminata appartenente all'attività corrente. |
| `classes/external/save_reaction.php:190` | `normalise_video_time` | Arrotonda il punto richiesto e lo limita alla durata configurata del media. |
| `classes/external/save_reaction.php:203` | `require_watched_position` | Richiede evidenza di visione server per il timestamp della reazione. |
| `classes/external/save_reaction.php:222` | `require_burst_limit` | Applica dieci reazioni ogni dieci secondi a tutte le sessioni di utente/attività. |
| `classes/external/save_reaction.php:249` | `has_duplicate_reaction` | Valuta sotto lock le finestre esatte per secondo visibile e reazione ripetuta. |
| `classes/external/save_reaction.php:291` | `ignored_reaction_response` | Costruisce la risposta riuscita comune a contesa lock e duplicati ignorati. |
| `classes/external/save_reaction.php:318` | `export_reaction_for_client` | Esporta la definizione validata per il rendering immediato nel client. |
| `classes/external/save_reaction.php:344` | `execute_returns` | Dichiara la struttura stabile del risultato e dei warning. |
| `classes/external/save_segment.php:47` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_segment.php:77` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/save_segment.php:177` | `validated_parameters` | Valida il payload esterno prima dei controlli sesskey e contesto. |
| `classes/external/save_segment.php:220` | `persist_segment` | Costruisce il segmento attendibile e ne aggiorna lo stato nella transazione del tracker. |
| `classes/external/save_segment.php:290` | `finalise_accepted_segment` | Emette gli eventi significativi, sincronizza il completamento e restituisce la risposta di successo. |
| `classes/external/save_segment.php:343` | `require_allowed_playback_rate` | Verifica le velocità ammesse prima di salvare un segmento, includendo il recupero dopo salti bloccati. |
| `classes/external/save_segment.php:362` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/start_playback.php:42` | `execute_parameters` | Callable PHP `execute_parameters`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/start_playback.php:60` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/external/start_playback.php:112` | `execute_returns` | Callable PHP `execute_returns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/form/forum_post_form.php:40` | `definition` | Callable PHP `definition`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/form/forum_post_form.php:116` | `validation` | Callable PHP `validation`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/form/microsoft_activity_reference_form.php:35` | `add_elements` | Add a collapsed metadata group without adding a player source option. |
| `classes/form/microsoft_activity_reference_form.php:76` | `errors` | Report local field errors using the same validator as the save callbacks. |
| `classes/form/microsoft_probe_form.php:47` | `definition` | Definisce il modulo POST senza alterare gli identificatori non validi. |
| `classes/form/microsoft_probe_form.php:111` | `validation` | Valida gli ID opachi nei campi prima della diagnostica remota. |
| `classes/form/microsoft_probe_form.php:148` | `identifier_errors` | Contratto identità Microsoft riutilizzabile `identifier_errors`; vedere DocBlock e regressioni native. |
| `classes/form/microsoft_probe_form.php:170` | `reference_errors` | Contratto identità Microsoft riutilizzabile `reference_errors`; vedere DocBlock e regressioni native. |
| `classes/form/microsoft_probe_form.php:195` | `resolve_target` | Contratto identità Microsoft riutilizzabile `resolve_target`; vedere DocBlock e regressioni native. |
| `classes/form/microsoft_probe_form.php:217` | `bound_reference` | Distinguishes trusted saved activity context, including empty references, from an editable general probe. |
| `classes/form/microsoft_probe_form.php:228` | `provider_link_errors` | Richiede account personale e ID video per aprire la pagina originale. |
| `classes/form/microsoft_search_form.php:47` | `definition` | Contratto ricerca Microsoft personale `definition`; vedere DocBlock e regressioni native. |
| `classes/form/microsoft_search_form.php:63` | `validation` | Contratto ricerca Microsoft personale `validation`; vedere DocBlock e regressioni native. |
| `classes/local/acknowledgement.php:46` | `is_enabled` | Callable PHP `is_enabled`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:57` | `has_visible_text` | Callable PHP `has_visible_text`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:69` | `timing` | Callable PHP `timing`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:82` | `requires_video_end` | Callable PHP `requires_video_end`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:94` | `statement_hash` | Callable PHP `statement_hash`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:108` | `progress_snapshot` | Callable PHP `progress_snapshot`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:133` | `has_reached_video_end` | Callable PHP `has_reached_video_end`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:168` | `can_confirm` | Callable PHP `can_confirm`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:180` | `analytics_summary` | Delega i riepiloghi con soglia privacy al servizio di analisi delle prese visione. |
| `classes/local/acknowledgement.php:191` | `current_record` | Callable PHP `current_record`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:215` | `confirm` | Callable PHP `confirm`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement.php:273` | `require_available_confirmation` | Rifiuta la conferma se la dichiarazione è disabilitata o gli id di utente/modulo sono invalidi. |
| `classes/local/acknowledgement.php:286` | `current_records` | Callable PHP `current_records`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/acknowledgement_analytics.php:38` | `summary` | Calcola conteggi, medie di avanzamento e indicatori di soppressione con soglia privacy. |
| `classes/local/acknowledgement_analytics.php:83` | `count_analytics_records` | Conta conferme valide, studenti distinti e snapshot di avanzamento immutabili. |
| `classes/local/acknowledgement_analytics.php:127` | `mask_counts` | Nasconde i conteggi esatti al di sotto della soglia privacy configurata. |
| `classes/local/analytics.php:51` | `resolve_duration` | Callable PHP `resolve_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:65` | `default_bin_size` | Callable PHP `default_bin_size`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:80` | `restrict_to_own_groups` | Callable PHP `restrict_to_own_groups`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:91` | `normalise_bin_size` | Callable PHP `normalise_bin_size`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:106` | `build` | Callable PHP `build`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:122` | `build_from_states` | Callable PHP `build_from_states`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:133` | `apply_privacy_threshold` | Callable PHP `apply_privacy_threshold`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:153` | `mask_timeline_bins` | Callable PHP `mask_timeline_bins`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:203` | `count_summary` | Callable PHP `count_summary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:226` | `reaction_summary` | Callable PHP `reaction_summary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:238` | `cluster_reactions` | Callable PHP `cluster_reactions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:298` | `validated_cluster_key` | Callable PHP `validated_cluster_key`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics.php:320` | `append_visible_reaction_cluster` | Callable PHP `append_visible_reaction_cluster`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_scope.php:42` | `matching_accessible_instances` | Facciata pubblica stabile per la scoperta scope stesso-video capability-safe. |
| `classes/local/analytics_scope.php:59` | `effective_groupmode` | Risolve la modalità gruppi Moodle effettiva per uno scope Analytics. |
| `classes/local/analytics_scope.php:91` | `accessible_group_ids` | Risolve i gruppi learner visibili a un report viewer. |
| `classes/local/analytics_scope.php:129` | `technical_identity` | Produce identità per id provider, hash upload o URL canonico. |
| `classes/local/analytics_scope.php:180` | `normalise_external_url` | Produce l’identità URL canonica dei media esterni. |
| `classes/local/analytics_scope.php:203` | `normalise_external_authority` | Costruisce host minuscolo e conserva soltanto le porte non predefinite per l'identità media esterna canonica. |
| `classes/local/analytics_scope.php:218` | `normalise_external_path` | Produce un percorso canonico non vuoto comprimendo i separatori ripetuti. |
| `classes/local/analytics_scope.php:229` | `normalise_external_query` | Ordina le chiavi query di primo livello e codifica la query canonica secondo RFC 3986. |
| `classes/local/analytics_scope_matcher.php:38` | `matching_accessible_instances` | Coordina identità, filtro capability, fallback corrente e ordinamento. |
| `classes/local/analytics_scope_matcher.php:63` | `matching_candidates` | Carica i candidati stesso-video specifici della sorgente. |
| `classes/local/analytics_scope_matcher.php:95` | `candidate_query_parts` | Costruisce join, predicati e parametri specifici della sorgente. |
| `classes/local/analytics_scope_matcher.php:135` | `filter_external_candidates` | Impone uguaglianza URL canonica alle sorgenti HTML5 esterne. |
| `classes/local/analytics_scope_matcher.php:151` | `accessible_candidates` | Mantiene i moduli candidati con capability report aggregato. |
| `classes/local/analytics_scope_matcher.php:174` | `include_accessible_current` | Ripristina l’attività corrente accessibile assente dai candidati. |
| `classes/local/analytics_scope_matcher.php:199` | `sort_current_first` | Applica l’ordine deterministico corrente/corso/nome/id. |
| `classes/local/analytics_scope_matcher.php:214` | `get_instance_record` | Carica il record completo dello scope Analytics corrente. |
| `classes/local/analytics_table_export.php:35` | `enabled_formats` | Callable PHP `enabled_formats`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_table_export.php:46` | `columns` | Callable PHP `columns`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_table_export.php:72` | `export_columns` | Callable PHP `export_columns`; costruisce le intestazioni della forma export standard senza riepiloghi evento. |
| `classes/local/analytics_table_export.php:86` | `export_columns_with_event_summaries` | Callable PHP `export_columns_with_event_summaries`; costruisce le intestazioni degli export con riepiloghi evento aggregati. |
| `classes/local/analytics_table_export.php:109` | `build_export_columns` | Costruttore interno condiviso dalle due forme export esplicite. |
| `classes/local/analytics_table_export.php:153` | `rows` | Callable PHP `rows`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_table_export.php:229` | `export_rows` | Costruisce la forma combinata selezionata conservando ordine pubblico delle righe e contratti privacy. |
| `classes/local/analytics_table_export.php:284` | `viewing_export_rows` | Prefissa e allinea righe timeline già privacy-safe. |
| `classes/local/analytics_table_export.php:310` | `event_summary_rows` | Aggiunge riepiloghi reazioni, segnalibri e integrità nell'ordine visualizzato. |
| `classes/local/analytics_table_export.php:360` | `integrity_summary_rows` | Costruisce righe integrità visibili o il fallback esplicito senza dati. |
| `classes/local/analytics_table_export.php:403` | `acknowledgement_summary_row` | Costruisce la riga allineata e privacy-safe delle prese visione. |
| `classes/local/analytics_table_export.php:433` | `acknowledgement_summary_values` | Risolve valori delle prese visione visibili, soppressi totalmente o solo nel progresso. |
| `classes/local/analytics_table_export.php:462` | `count_summary_values` | Risolve conteggi evento e studenti privacy-safe. |
| `classes/local/analytics_table_export.php:484` | `event_summary_row` | Allinea un riepilogo evento aggregato alle colonne dell'export combinato. |
| `classes/local/analytics_timeline.php:39` | `resolve_duration` | Callable PHP `resolve_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:57` | `default_bin_size` | Callable PHP `default_bin_size`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:80` | `normalise_bin_size` | Callable PHP `normalise_bin_size`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:108` | `build` | Callable PHP `build`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:182` | `accumulate_segments` | Callable PHP `accumulate_segments`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:225` | `build_from_states` | Callable PHP `build_from_states`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:265` | `add_user_intervals` | Callable PHP `add_user_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/analytics_timeline.php:301` | `add_interval_to_map` | Callable PHP `add_interval_to_map`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/completion_config.php:39` | `required_reaction_ids` | Funzione/metodo PHP nominato `required_reaction_ids`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:62` | `reaction_checks` | Valuta soltanto le condizioni reazione attive prima dell’aggregazione AND/OR. |
| `classes/local/completion_config.php:102` | `combine_checks` | Combina le condizioni di completamento attive con la policy AND/OR rigorosa esistente. |
| `classes/local/completion_config.php:119` | `has_custom_rules` | Funzione/metodo PHP nominato `has_custom_rules`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:147` | `has_required_reactions` | Funzione/metodo PHP nominato `has_required_reactions`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:167` | `required_reaction_activity_set` | Funzione/metodo PHP nominato `required_reaction_activity_set`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:188` | `reset_required_reaction_cache` | Funzione/metodo PHP nominato `reset_required_reaction_cache`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:203` | `active_condition_descriptions` | Funzione/metodo PHP nominato `active_condition_descriptions`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/completion_config.php:236` | `reaction_condition_descriptions` | Costruisce le descrizioni ordinate delle condizioni di completamento basate sulle reazioni per la descrizione composita pubblica. |
| `classes/local/completion_config.php:281` | `signature` | Funzione/metodo PHP nominato `signature`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/course_analytics.php:45` | `get_course_rows` | Callable PHP `get_course_rows`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics.php:130` | `summarise_states` | Callable PHP `summarise_states`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics.php:173` | `latest_states_by_user` | Callable PHP `latest_states_by_user`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics.php:191` | `median` | Callable PHP `median`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics.php:211` | `largest_adjacent_drop` | Callable PHP `largest_adjacent_drop`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics.php:254` | `summarise_period_segments` | Funzione/metodo PHP nominato `summarise_period_segments`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/course_analytics.php:291` | `segments_by_user_in_period` | Callable PHP `segments_by_user_in_period`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/course_analytics_loader.php:42` | `scopes` | Seleziona attività visibili e scope dei learner filtrati per capability. |
| `classes/local/course_analytics_loader.php:105` | `course_instances` | Carica le attività del corso col filtro opzionale prima dei controlli di visibilità. |
| `classes/local/course_analytics_loader.php:136` | `load_states_for_scopes` | Funzione/metodo PHP nominato `load_states_for_scopes`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/course_analytics_loader.php:172` | `load_period_segments_for_scopes` | Funzione/metodo PHP nominato `load_period_segments_for_scopes`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/course_analytics_loader.php:233` | `load_event_summaries_for_scopes` | Funzione/metodo PHP nominato `load_event_summaries_for_scopes`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/csv_event_context.php:62` | `__construct` | Raccoglie gli input stabili per attività, utenti e formato CSV delle righe evento. |
| `classes/local/csv_event_timestamps.php:43` | `__construct` | Raccoglie il tempo rappresentativo e gli estremi di una riga evento CSV. |
| `classes/local/csv_event_writer.php:68` | `__construct` | Callable PHP `__construct`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_event_writer.php:99` | `write` | Callable PHP `write`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:53` | `delimiter_options` | Callable PHP `delimiter_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:68` | `delimiter_options_with_inherit` | Callable PHP `delimiter_options_with_inherit`; restituisce le opzioni dell'attività con ereditarietà esplicita dal sito. |
| `classes/local/csv_export.php:81` | `delimiter` | Callable PHP `delimiter`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:105` | `field_options` | Callable PHP `field_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:115` | `unavailable_reasons` | Return the specific permission, visibility or identity-configuration reason for each unavailable field. |
| `classes/local/csv_export.php:130` | `form_field_options` | Callable PHP `form_field_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:139` | `site_default_fields` | Callable PHP `site_default_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:150` | `activity_fields` | Callable PHP `activity_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:160` | `form_element_name` | Callable PHP `form_element_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:172` | `process_form_fields` | Callable PHP `process_form_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:182` | `selected_user_fields` | Callable PHP `selected_user_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:193` | `load_users` | Callable PHP `load_users`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:203` | `event_headers` | Callable PHP `event_headers`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:226` | `identity_headers` | Callable PHP `identity_headers`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:242` | `identity_values` | Callable PHP `identity_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:272` | `cluster_notes` | Callable PHP `cluster_notes`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:322` | `write_utf8_bom` | Callable PHP `write_utf8_bom`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:334` | `write_row` | Callable PHP `write_row`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export.php:359` | `safe_value` | Callable PHP `safe_value`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:56` | `field_options` | Callable PHP `field_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:99` | `unavailable_reasons` | Explain actual field restrictions without treating Moodle's identity display list as an admin permission. |
| `classes/local/csv_export_fields.php:134` | `standard_field_reason` | Apply the standard-profile read rules used by Moodle's user details API. |
| `classes/local/csv_export_fields.php:165` | `profile_field_reasons` | Reuse custom-profile visibility, using the explicit course rather than the global course fallback. |
| `classes/local/csv_export_fields.php:197` | `form_field_options` | Callable PHP `form_field_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:223` | `site_default_fields` | Callable PHP `site_default_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:238` | `activity_fields` | Callable PHP `activity_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:253` | `form_element_name` | Callable PHP `form_element_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:265` | `process_form_fields` | Callable PHP `process_form_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:291` | `submitted_fields` | Raccoglie le scelte CSV inviate conservando le preferenze salvate non disponibili. |
| `classes/local/csv_export_fields.php:314` | `selected_user_fields` | Callable PHP `selected_user_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:327` | `load_users` | Callable PHP `load_users`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_fields.php:362` | `normalise_field_list` | Callable PHP `normalise_field_list`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_identity.php:46` | `identity_headers` | Callable PHP `identity_headers`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_identity.php:76` | `identity_values` | Callable PHP `identity_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_identity.php:113` | `field_label` | Callable PHP `field_label`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_identity.php:131` | `field_value` | Callable PHP `field_value`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/csv_export_identity.php:161` | `user_field_value` | Pulisce un valore utente configurato e formatta il nome di un paese riconosciuto per il CSV. |
| `classes/local/csv_export_identity.php:179` | `video_url` | Callable PHP `video_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/focus_policy.php:39` | `exception_group` | Restituisce il gruppo corso nascosto per le eccezioni focus, quando esiste. |
| `classes/local/focus_policy.php:60` | `ensure_exception_group` | Crea o ripara in modo idempotente il gruppo nascosto e non partecipante. |
| `classes/local/focus_policy.php:93` | `delete_exception_groups` | Implementa `delete_exception_groups` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/focus_policy.php:115` | `user_has_exception` | Risolve la membership core diretta senza esporre l’appartenenza nascosta. |
| `classes/local/focus_policy.php:139` | `effective_policy` | Riduce soltanto il blur strict per i membri autorizzati del gruppo. |
| `classes/local/form_definition.php:35` | `add_source_elements` | Costruisce il selettore sorgenti con valori abilitati e valore disabilitato esplicito in modifica. |
| `classes/local/form_definition.php:49` | `add_duration_elements` | Costruisce input/stati durata e configurazione DOM con escape esadecimale, registrando l'init AMD sulla pagina fornita. |
| `classes/local/form_definition.php:158` | `add_caption_elements` | Costruisce sottotitoli/testo temporizzato con default sito originali, dipendenze provider e permessi di override per corso. |
| `classes/local/form_definition.php:238` | `add_transcript_and_chapter_elements` | Costruisce campi trascrizioni/capitoli indipendenti dal provider con opzioni file WebVTT canoniche. |
| `classes/local/form_definition.php:320` | `add_player_behavior_elements` | Costruisce il comportamento player con default booleani sito, ereditarietà numerica, nota larghezza accessibile e permessi per corso. |
| `classes/local/form_definition.php:412` | `add_html5_control_elements` | Costruisce i controlli HTML5 consentiti dal sito con visibilità per upload e permessi di override per corso. |
| `classes/local/form_definition.php:490` | `add_playback_speed_elements` | Costruisce le velocità consentite dal sito con valori piatti e permessi di override per corso. |
| `classes/local/form_definition.php:551` | `add_csv_elements` | Costruisce opzioni di delimitatore e campi CSV con il contesto effettivo dei permessi Moodle. |
| `classes/local/form_definition.php:619` | `add_forum_elements` | Aggiunge il gruppo Forum con opzioni del corso e impostazioni salvate dell’attività. |
| `classes/local/form_definition.php:688` | `add_integrity_elements` | Aggiunge i controlli integrità inizialmente disabilitati e il riepilogo della policy focus effettiva del sito. |
| `classes/local/form_definition.php:760` | `add_random_pause_override_elements` | Crea due campi raw facoltativi con etichette di sito, aiuto e descrizione accessibile comune. |
| `classes/local/form_definition.php:790` | `add_acknowledgement_elements` | Aggiunge i campi presa visione con contesto, tempi e opzioni editor originali. |
| `classes/local/form_playback_settings.php:35` | `add_elements` | Costruisce default riproduzione controllati dal sito con avviso di blocco e maschera dei sette campi originali per corso. |
| `classes/local/form_playback_settings.php:126` | `add_rate_limit_elements` | Costruisce le scelte di velocità massima e seek bloccato con i valori originali in centesimi. |
| `classes/local/form_preprocessing.php:36` | `reaction_defaults` | Callable PHP `reaction_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:98` | `reaction_notice_defaults` | Callable PHP `reaction_notice_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:119` | `completion_defaults` | Callable PHP `completion_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:147` | `grade_and_media_defaults` | Callable PHP `grade_and_media_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:169` | `playback_defaults` | Callable PHP `playback_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:214` | `csv_defaults` | Callable PHP `csv_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_preprocessing.php:241` | `site_defaults` | Callable PHP `site_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/form_reaction_settings.php:36` | `add_elements` | Costruisce controlli reaction generali, editor avviso, default cluster e selettore preset prima delle righe ripetute. |
| `classes/local/form_reaction_settings.php:146` | `add_row_elements` | Costruisce la riga reaction nell’ordine canonico con opzioni immagini sicure, poi registra le regole di visibilità icone. |
| `classes/local/form_reaction_settings.php:244` | `add_row_visibility` | Mantiene controlli valore/selettore/file dipendenti dal tipo icona selezionato nella stessa riga. |
| `classes/local/form_reaction_settings.php:308` | `apply_completion_lock` | Applica il blocco originale di completamento per corso ai campi generali e al numero effettivo delle righe. |
| `classes/local/form_reaction_settings.php:329` | `add_notice_elements` | Costruisce l'editor avviso nel contesto originale con allegati e HTML fidato disabilitati. |
| `classes/local/form_validation.php:35` | `source_availability_errors` | Rifiuta scelte vuote, non supportate o disabilitate prima della validazione di URL/file. |
| `classes/local/form_validation.php:59` | `scalar_settings_errors` | Funzione/metodo PHP nominato `scalar_settings_errors`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/form_validation.php:93` | `completion_percent_errors` | Valida la percentuale di completamento opzionale con suffisso o fallback e restituisce l'errore del gruppo. |
| `classes/local/form_validation.php:115` | `bounded_integer_errors` | Valida un'impostazione intera opzionale rispetto a limiti inclusivi. |
| `classes/local/form_validation.php:140` | `reaction_requirement_errors` | Valida la dipendenza tra requisiti reazioni abilitati, numero minimo e modalità tutti-i-tipi. |
| `classes/local/form_validation.php:158` | `reaction_preset_errors` | Valida il JSON opzionale non vuoto del preset reazioni. |
| `classes/local/form_validation.php:182` | `acknowledgement_errors` | Funzione/metodo PHP nominato `acknowledgement_errors`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/form_validation.php:223` | `completion_rule_enabled` | Combina i predicati espliciti di completamento percentuale, reazioni e presa visione. |
| `classes/local/form_validation.php:236` | `percentage_completion_rule_enabled` | Rileva una regola percentuale positiva sostenuta da una durata configurata. |
| `classes/local/form_validation.php:251` | `reaction_completion_rule_enabled` | Rileva regole attive su minimo, tutti i tipi o singole reazioni obbligatorie. |
| `classes/local/form_validation.php:269` | `acknowledgement_completion_rule_enabled` | Rileva una regola attiva di completamento per presa visione. |
| `classes/local/form_validation.php:282` | `duration_errors` | Funzione/metodo PHP nominato `duration_errors`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/form_validation.php:316` | `detected_duration` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `classes/local/form_validation.php:335` | `duration_probe` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `classes/local/form_validation.php:351` | `probe_matches_source` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `classes/local/forum_bridge.php:47` | `resolve_destination` | Callable PHP `resolve_destination`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/forum_bridge.php:99` | `get_group_options` | Callable PHP `get_group_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/forum_bridge.php:135` | `can_choose_subscription` | Callable PHP `can_choose_subscription`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/forum_bridge.php:156` | `validate_timestamp_access` | Funzione/metodo PHP nominato `validate_timestamp_access`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/forum_bridge.php:209` | `create_discussion` | Callable PHP `create_discussion`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/instance_settings_policy.php:40` | `enforce` | Implementa `enforce` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/instance_settings_policy.php:60` | `restore_player_fields` | Implementa `restore_player_fields` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/instance_settings_policy.php:112` | `restore_completion_fields` | Implementa `restore_completion_fields` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/instance_settings_policy.php:149` | `restore_reaction_requirements` | Implementa `restore_reaction_requirements` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/instance_settings_policy.php:184` | `restore_checkbox_aliases` | Implementa `restore_checkbox_aliases` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/instance_settings_policy.php:202` | `config` | Implementa `config` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/integrity.php:78` | `normalise_random_pause_bounds` | Callable PHP `normalise_random_pause_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:100` | `random_pause_bounds` | Callable PHP `random_pause_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:114` | `focus_loss_policy` | Callable PHP `focus_loss_policy`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:126` | `focus_loss_grace_seconds` | Callable PHP `focus_loss_grace_seconds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:139` | `validate_event_type` | Callable PHP `validate_event_type`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:152` | `label_string` | Callable PHP `label_string`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/integrity.php:164` | `summarise` | Callable PHP `summarise`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/learner_scope.php:41` | `sql` | Callable PHP `sql`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/learner_scope.php:79` | `sql_for_group_ids` | Funzione/metodo PHP nominato `sql_for_group_ids`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/learner_scope.php:120` | `prefix_named_params` | Callable PHP `prefix_named_params`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/learner_scope.php:146` | `can_participate` | Funzione/metodo PHP nominato `can_participate`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/learner_scope.php:160` | `user_is_visible` | Callable PHP `user_is_visible`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/microsoft_activity_reference.php:41` | `diagnostic_context` | Checks site/course permissions and reads the current saved activity reference without OAuth or writes. |
| `classes/local/microsoft_activity_reference.php:60` | `canonical` | Canonicalise a bounded stored identity; empty and null mean no reference. |
| `classes/local/microsoft_activity_reference.php:73` | `decode` | Validate exact scalar fields before using the existing opaque-id grammar. |
| `classes/local/microsoft_activity_reference.php:108` | `encode` | Encode only fields produced by the local validators. |
| `classes/local/microsoft_activity_reference.php:118` | `to_backup` | Export resource ids while discarding every local OAuth binding. |
| `classes/local/microsoft_activity_reference.php:133` | `from_backup` | Restore a portable identity without guessing the destination OAuth service. |
| `classes/local/microsoft_activity_reference.php:153` | `process_form_fields` | Preserve sparse updates and require deliberate authorised changes or binding. |
| `classes/local/microsoft_activity_reference.php:196` | `selected_issuer` | Inspect the configured service locally without asking for consent or tokens. |
| `classes/local/microsoft_graph.php:44` | `__construct` | Funzione diagnostica provider `__construct`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:58` | `resource_url` | Funzione diagnostica provider `resource_url`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:81` | `inspect` | Funzione diagnostica provider `inspect`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:97` | `video_link` | Gestisce il contratto della pagina Microsoft: video_link. |
| `classes/local/microsoft_graph.php:121` | `video_preview` | Funzione PHP `video_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_graph.php:141` | `request_preview` | Funzione PHP `request_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_graph.php:179` | `get_metadata` | Gestisce il contratto della pagina Microsoft: get_metadata. |
| `classes/local/microsoft_graph.php:220` | `decode_metadata` | Decodifica JSON limitato e verifica l’identità prima della selezione dei metadati. |
| `classes/local/microsoft_graph.php:237` | `http_status` | Funzione diagnostica provider `http_status`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:255` | `drive_metadata` | Funzione diagnostica provider `drive_metadata`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:268` | `video_metadata` | Funzione diagnostica provider `video_metadata`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph.php:295` | `video_mime_type` | Valida il confine MIME file/video e restituisce solo il tipo normalizzato. |
| `classes/local/microsoft_graph_probe.php:42` | `__construct` | Funzione diagnostica provider `__construct`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph_probe.php:55` | `run` | Funzione diagnostica provider `run`; il DocBlock definisce input, output ed effetti. |
| `classes/local/microsoft_graph_search.php:37` | `__construct` | Contratto ricerca Microsoft personale `__construct`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_graph_search.php:48` | `resource_url` | Contratto ricerca Microsoft personale `resource_url`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_graph_search.php:64` | `valid_query` | Contratto ricerca Microsoft personale `valid_query`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_graph_search.php:79` | `search` | Contratto ricerca Microsoft personale `search`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_graph_search.php:113` | `http_status` | Contratto ricerca Microsoft personale `http_status`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_link_result.php:42` | `__construct` | Gestisce il contratto della pagina Microsoft: __construct. |
| `classes/local/microsoft_link_result.php:66` | `diagnostic` | Gestisce il contratto della pagina Microsoft: diagnostic. |
| `classes/local/microsoft_link_result.php:75` | `url` | Gestisce il contratto della pagina Microsoft: url. |
| `classes/local/microsoft_link_result.php:84` | `jsonSerialize` | Gestisce il contratto della pagina Microsoft: jsonSerialize. |
| `classes/local/microsoft_link_result.php:97` | `is_supported_url` | Gestisce il contratto della pagina Microsoft: is_supported_url. |
| `classes/local/microsoft_link_result.php:114` | `is_supported_origin` | Gestisce il contratto della pagina Microsoft: is_supported_origin. |
| `classes/local/microsoft_link_result.php:132` | `has_bearer_query` | Gestisce il contratto della pagina Microsoft: has_bearer_query. |
| `classes/local/microsoft_preview_result.php:45` | `__construct` | Funzione PHP `__construct` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:76` | `from_response` | Converte JSON anteprima circoscritto in URL privato e diagnostica redatta; JSON malformato gestito dal confine errori Graph. |
| `classes/local/microsoft_preview_result.php:100` | `diagnostic` | Funzione PHP `diagnostic` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:109` | `url` | Funzione PHP `url` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:118` | `jsonSerialize` | Funzione PHP `jsonSerialize` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:128` | `is_supported_url` | Funzione PHP `is_supported_url` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:149` | `is_supported_origin` | Funzione PHP `is_supported_origin` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_preview_result.php:171` | `has_embedded_authorisation` | Contratto anteprima privata `has_embedded_authorisation`; vedere documentazione sorgente e test nativi. |
| `classes/local/microsoft_search_result.php:39` | `__construct` | Contratto ricerca Microsoft personale `__construct`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:53` | `diagnostic` | Contratto ricerca Microsoft personale `diagnostic`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:62` | `items` | Contratto ricerca Microsoft personale `items`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:71` | `jsonSerialize` | Contratto ricerca Microsoft personale `jsonSerialize`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:84` | `from_response` | Contratto ricerca Microsoft personale `from_response`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:109` | `video_rows` | Contratto ricerca Microsoft personale `video_rows`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:130` | `local_video` | Contratto ricerca Microsoft personale `local_video`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:142` | `video_row` | Contratto ricerca Microsoft personale `video_row`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:166` | `valid_name` | Contratto ricerca Microsoft personale `valid_name`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_search_result.php:177` | `video_fields` | Contratto ricerca Microsoft personale `video_fields`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_user_connection.php:48` | `__construct` | Gestisce il collegamento OAuth personale: __construct. |
| `classes/local/microsoft_user_connection.php:59` | `begin` | Gestisce il collegamento OAuth personale: begin. |
| `classes/local/microsoft_user_connection.php:106` | `complete` | Gestisce il collegamento OAuth personale: complete. |
| `classes/local/microsoft_user_connection.php:137` | `status` | Gestisce il collegamento OAuth personale: status. |
| `classes/local/microsoft_user_connection.php:144` | `require_start_request` | Gestisce il collegamento OAuth personale: require_start_request. |
| `classes/local/microsoft_user_connection.php:160` | `configured_issuer` | Gestisce il collegamento OAuth personale: configured_issuer. |
| `classes/local/microsoft_user_connection.php:184` | `return_url` | Gestisce il collegamento OAuth personale: return_url. |
| `classes/local/microsoft_user_connection.php:200` | `supported_login` | Gestisce il collegamento OAuth personale: supported_login. |
| `classes/local/microsoft_user_connection.php:216` | `matching_request` | Gestisce il collegamento OAuth personale: matching_request. |
| `classes/local/microsoft_user_probe.php:42` | `__construct` | Gestisce il contratto Microsoft personale: __construct. |
| `classes/local/microsoft_user_probe.php:60` | `run` | Gestisce il contratto Microsoft personale: run. |
| `classes/local/microsoft_user_probe.php:72` | `video_link` | Gestisce il contratto della pagina Microsoft: video_link. |
| `classes/local/microsoft_user_probe.php:84` | `video_preview` | Funzione PHP `video_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_user_probe.php:97` | `execute` | Gestisce il contratto della pagina Microsoft: execute. |
| `classes/local/microsoft_user_probe.php:124` | `search_videos` | Contratto ricerca Microsoft personale `search_videos`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_user_probe.php:145` | `initial_result` | Contratto ricerca Microsoft personale `initial_result`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_user_probe.php:163` | `prepare_client` | Contratto ricerca Microsoft personale `prepare_client`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_user_probe.php:198` | `inspect_resource` | Funzione PHP `inspect_resource` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `classes/local/microsoft_user_probe.php:215` | `valid_target` | Gestisce il contratto della pagina Microsoft: valid_target. |
| `classes/local/microsoft_video_reference.php:40` | `__construct` | Contratto identità Microsoft riutilizzabile `__construct`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:60` | `from_json` | Contratto identità Microsoft riutilizzabile `from_json`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:81` | `valid_payload` | Contratto identità Microsoft riutilizzabile `valid_payload`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:94` | `assert_issuer` | Contratto identità Microsoft riutilizzabile `assert_issuer`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:105` | `target` | Contratto identità Microsoft riutilizzabile `target`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:118` | `encode` | Contratto identità Microsoft riutilizzabile `encode`; vedere DocBlock e regressioni native. |
| `classes/local/microsoft_video_reference.php:130` | `for_result` | Contratto identità Microsoft riutilizzabile `for_result`; vedere DocBlock e regressioni native. |
| `classes/local/personal_item.php:33` | `is_deleted` | Implementa `is_deleted` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/personal_item.php:50` | `erase` | Implementa `erase` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/personal_item.php:95` | `require_owner` | Implementa `require_owner` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/personal_item.php:119` | `trigger_deleted_event` | Implementa `trigger_deleted_event` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/playback_recovery.php:41` | `recover` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/playback_recovery.php:91` | `candidates` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/playback_recovery.php:143` | `eligible` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/playback_recovery.php:171` | `valid_bounds` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/playback_recovery.php:185` | `valid_rate` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/playback_recovery.php:198` | `starved_span` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/privacy_manager.php:47` | `retention_period_seconds` | Callable PHP `retention_period_seconds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:68` | `retention_cutoff_timestamp` | Callable PHP `retention_cutoff_timestamp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:83` | `timestamp_is_retained` | Callable PHP `timestamp_is_retained`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:94` | `delete_user_data_in_context` | Callable PHP `delete_user_data_in_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:121` | `delete_all_user_data_in_context` | Callable PHP `delete_all_user_data_in_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:157` | `delete_expired_records` | Callable PHP `delete_expired_records`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_manager.php:244` | `delete_legacy_pseudonymous_records` | Callable PHP `delete_legacy_pseudonymous_records`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:38` | `delete_expired_pair` | Callable PHP `delete_expired_pair`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:104` | `synchronise_completion_safely` | Sincronizza il completamento dopo il commit con il lock esistente e conteggia gli errori. |
| `classes/local/privacy_retention_pair.php:139` | `rebuild_retained_state` | Ricostruisce lo stato trattenuto nel lock e nella transazione del chiamante. |
| `classes/local/privacy_retention_pair.php:181` | `delete_expired_personal_rows` | Cancella segmenti, reazioni, eventi di integrità e prese visione scaduti nel lock e nella transazione del chiamante. |
| `classes/local/privacy_retention_pair.php:221` | `server_guard_is_recent` | Callable PHP `server_guard_is_recent`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:245` | `count_and_delete` | Callable PHP `count_and_delete`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:262` | `load_activity` | Callable PHP `load_activity`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:288` | `has_retained_state_inputs` | Callable PHP `has_retained_state_inputs`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:325` | `earliest_retained_timestamp` | Callable PHP `earliest_retained_timestamp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:367` | `delete_state` | Callable PHP `delete_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/privacy_retention_pair.php:391` | `synchronise_completion` | Callable PHP `synchronise_completion`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/provider_connection.php:47` | `issuer_options` | Callable `issuer_options` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `classes/local/provider_connection.php:67` | `configuration_status` | Callable `configuration_status` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `classes/local/provider_connection.php:117` | `user_configuration_status` | Gestisce il contratto Microsoft personale: user_configuration_status. |
| `classes/local/provider_connection.php:134` | `microsoft_endpoints_supported` | Gestisce il contratto Microsoft personale: microsoft_endpoints_supported. |
| `classes/local/provider_connection.php:151` | `definition` | Callable `definition` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `classes/local/provider_connection.php:164` | `is_https_url` | Callable `is_https_url` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `classes/local/random_pause_policy.php:33` | `parse_override` | Valida secondi interi facoltativi: vuoto/zero automatico, valori espliciti 60–7200, input non valido rifiutato. |
| `classes/local/random_pause_policy.php:57` | `normalise_overrides` | Normalizza i due valori salvati/importati conservando gli zeri automatici e ordinando coppie esplicite invertite. |
| `classes/local/random_pause_policy.php:77` | `activity_bounds` | Risolve terzi della durata o riserva sito e applica ciascun limite docente senza invertire quello automatico. |
| `classes/local/random_pause_policy.php:100` | `automatic_bounds` | Calcola terzi arrotondati della durata salvata entro 60–7200 secondi, con riserva sito se durata non valida. |
| `classes/local/random_pause_policy.php:115` | `form_errors` | Valida ciascun limite prima della conversione intera e segnala una coppia esplicita invertita. |
| `classes/local/reaction_form_validation.php:37` | `reaction_text_icon_errors` | Callable PHP `reaction_text_icon_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/reaction_form_validation.php:65` | `reaction_details_errors` | Callable PHP `reaction_details_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/reaction_write_service.php:46` | `complete` | Esegue la pipeline cache, evento, aggregati e completion dopo l'inserimento della reazione. |
| `classes/local/reaction_write_service.php:103` | `trigger_event` | Emette `reaction_saved` e converte gli errori evento nel warning limitato già previsto. |
| `classes/local/report_access.php:40` | `has_legacy_full_access` | Callable PHP `report_access::has_legacy_full_access`; verifica retrocompatibile della capability completa di report. |
| `classes/local/report_access.php:54` | `can_view_aggregate` | Callable PHP `report_access::can_view_aggregate`; policy di visualizzazione aggregata con fallback legacy e implicazione dalla vista individuale. |
| `classes/local/report_access.php:67` | `can_view_individual` | Callable PHP `report_access::can_view_individual`; policy di visualizzazione learner-level con fallback legacy completo. |
| `classes/local/report_access.php:79` | `can_export_aggregate` | Callable PHP `report_access::can_export_aggregate`; policy di download aggregato con fallback legacy completo. |
| `classes/local/report_access.php:91` | `can_export_individual` | Callable PHP `report_access::can_export_individual`; policy di download learner-level con fallback legacy completo. |
| `classes/local/report_access.php:104` | `minimum_users` | Implementa `minimum_users` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/report_aggregation.php:36` | `analytics_viewer_drops` | Individuazione pura dei cali di viewer tra bin Analytics visibili e contigui; bin soppressi o non disponibili interrompono la continuità. |
| `classes/local/report_aggregation.php:64` | `sort_reaction_clusters` | Ordinamento puro in-place dei cluster di reazione completati per etichetta, numero di clic o timestamp. |
| `classes/local/report_analytics_query.php:41` | `analytics_scope_condition` | Costruisce SQL scope Analytics capability-safe con restrizioni learner e gruppi canoniche. |
| `classes/local/report_analytics_query.php:106` | `analytics_reaction_condition` | Aggiunge vincoli per reazioni standard e provider opzionale a uno scope Analytics. |
| `classes/local/report_analytics_query.php:131` | `analytics_bookmark_condition` | Aggiunge vincoli bookmark e provider opzionale a uno scope Analytics. |
| `classes/local/report_analytics_query.php:155` | `analytics_integrity_condition` | Aggiunge il vincolo provider opzionale a uno scope integrity Analytics. |
| `classes/local/report_analytics_query.php:180` | `analytics_state_condition` | Aggiunge il vincolo provider opzionale all'intero scope state Analytics. |
| `classes/local/report_analytics_query.php:202` | `analytics_segment_condition` | Aggiunge vincoli per segmenti validati e provider opzionale a uno scope Analytics. |
| `classes/local/report_analytics_query.php:228` | `acknowledgement_scope_condition` | Costruisce SQL capability-safe per le prese visione della versione corrente. |
| `classes/local/report_event_query.php:41` | `reaction_event_condition` | Costruisce SQL degli eventi reazione con scope learner e filtri report opzionali. |
| `classes/local/report_event_query.php:83` | `bookmark_event_condition` | Costruisce SQL degli eventi bookmark con scope learner e filtri report opzionali. |
| `classes/local/report_event_query.php:119` | `integrity_event_condition` | Costruisce SQL degli eventi integrity con scope learner e filtri report opzionali. |
| `classes/local/report_event_query.php:156` | `note_user_condition` | Costruisce SQL per individuare learner con note personali e filtro learner opzionale. |
| `classes/local/report_event_query.php:184` | `note_event_condition` | Costruisce SQL delle note personali con scope learner e limiti inclusivi di creazione. |
| `classes/local/report_event_query.php:218` | `state_condition` | Costruisce SQL delle righe state con scope learner e filtro learner opzionale. |
| `classes/local/report_event_query.php:244` | `segment_user_condition` | Costruisce SQL per individuare utenti segmenti con scope learner canonico. |
| `classes/local/report_integrity_view.php:43` | `integrity_summary` | Renderizza lo stato integrità privacy-safe con registrazione attiva. |
| `classes/local/report_integrity_view.php:106` | `integrity_disabled_summary` | Renderizza lo stato informativo esplicito con registrazione disattivata. |
| `classes/local/report_integrity_view.php:118` | `integrity_controls_without_recording_summary` | Renderizza lo stato di avviso esplicito con soli controlli focus. |
| `classes/local/report_integrity_view.php:130` | `integrity_intro` | Costruisce titolo e testo esplicativo condivisi della sezione integrità. |
| `classes/local/report_integrity_view.php:151` | `integrity_unavailable_summary` | Renderizza uno stato integrità privo della tabella eventi. |
| `classes/local/report_integrity_view.php:165` | `integrity_section` | Racchiude il contenuto nel landmark accessibile della sezione integrità. |
| `classes/local/report_summary_view.php:38` | `reaction_summary` | Renderizza i totali delle reazioni in forma privacy-safe. |
| `classes/local/report_summary_view.php:61` | `bookmark_summary` | Renderizza il riepilogo privacy-safe dell'uso dei segnalibri. |
| `classes/local/report_summary_view.php:127` | `acknowledgement_summary` | Renderizza aggregati e progresso privacy-safe delle prese visione. |
| `classes/local/report_summary_view.php:200` | `acknowledgement_values` | Risolve i valori delle schede sotto soppressione privacy completa o del solo progresso. |
| `classes/local/report_summary_view.php:233` | `acknowledgement_notice` | Renderizza avvisi di disponibilità, privacy e progresso legacy delle prese visione. |
| `classes/local/report_support.php:40` | `section_label_html` | Implementa `section_label_html` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/report_support.php:54` | `user_label` | Formatta le etichette utente rispettando la visibilità email. |
| `classes/local/report_support.php:73` | `user_label_html` | Implementa `user_label_html` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/report_support.php:84` | `dashboard_count_cell` | Implementa `dashboard_count_cell` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `classes/local/report_support.php:104` | `analytics_prefers_state_fallback` | Seleziona il fallback state per priorità viewer ed epsilon sui secondi unici. |
| `classes/local/report_support.php:119` | `analytics_highlights` | Seleziona highlight Analytics più visti, più riprodotti e maggiori cali. |
| `classes/local/report_support.php:159` | `analytics_acknowledgement_timing_counts` | Conta i bucket timing delle prese visione con fallback canonico. |
| `classes/local/report_support.php:181` | `user_options` | Costruisce opzioni utente per priorità preservando la privacy. |
| `classes/local/report_support.php:213` | `cluster_reaction_events` | Costruisce cluster di reazioni limitati con conteggio studenti e ordine stabili. |
| `classes/local/report_support.php:282` | `tabs` | Costruisce i tab del report docente in base alle capability. |
| `classes/local/report_time_filter.php:36` | `date_to_timestamp` | Converte una data ISO valida nell'inizio giornata del fuso utente, altrimenti restituisce zero. |
| `classes/local/report_time_filter.php:55` | `end_date_to_timestamp` | Converte una data ISO valida nel limite inclusivo di fine giornata, altrimenti restituisce zero. |
| `classes/local/report_time_filter.php:77` | `optional_time_param` | Seleziona i componenti strutturati quando presenti e conserva altrimenti il parsing legacy a due punti. |
| `classes/local/report_time_filter.php:94` | `duration_filter` | Renderizza il controllo report accessibile per ore/minuti/secondi. |
| `classes/local/report_time_filter.php:151` | `request_components` | Legge i tre componenti strutturati distinguendo valori assenti e vuoti. |
| `classes/local/report_time_filter.php:165` | `has_submitted_components` | Rileva se la richiesta ha selezionato il parsing strutturato. |
| `classes/local/report_time_filter.php:175` | `structured_time` | Compone componenti validati in secondi non negativi. |
| `classes/local/report_time_filter.php:193` | `has_component_value` | Distingue un filtro strutturato interamente vuoto dal valore numerico zero. |
| `classes/local/report_time_filter.php:206` | `validate_component_digits` | Rifiuta componenti durata strutturati non decimali. |
| `classes/local/report_time_filter.php:220` | `component_integer` | Normalizza un componente vuoto a zero e uno validato a intero. |
| `classes/local/report_time_filter.php:231` | `validate_minute_second_range` | Impone i limiti canonici 0–59 per minuti e secondi. |
| `classes/local/report_time_filter.php:243` | `legacy_time` | Conserva il parsing retrocompatibile MM:SS e HH:MM:SS. |
| `classes/local/report_time_filter.php:257` | `throw_invalid_time` | Solleva l'eccezione canonica per un parametro temporale report invalido. |
| `classes/local/report_timeline_view.php:71` | `analytics_interval` | Formatta un intervallo Analytics usando i timestamp video canonici. |
| `classes/local/report_timeline_view.php:85` | `analytics_heatmap` | Renderizza heatmap delle visualizzazioni uniche e marker dei cluster reazioni. |
| `classes/local/report_timeline_view.php:155` | `heatmap_legend` | Renderizza la legenda accessibile della heatmap. |
| `classes/local/report_timeline_view.php:204` | `reaction_clusters` | Renderizza cluster reazioni privacy-safe indipendentemente dalle Analytics di visione. |
| `classes/local/report_timeline_view.php:240` | `analytics_retention` | Renderizza il grafico privacy-safe della retention. |
| `classes/local/report_timeline_view.php:297` | `heatmap_bin_markup` | Renderizza un intervallo heatmap visibile, parzialmente nascosto o soppresso. |
| `classes/local/report_timeline_view.php:349` | `heatmap_reaction_marker_markup` | Renderizza un marker reazione privacy-safe sopra la heatmap. |
| `classes/local/report_timeline_view.php:380` | `retention_privacy_state` | Rileva se le regole privacy nascondono l'intera serie retention. |
| `classes/local/report_timeline_view.php:406` | `retention_grid_markup` | Renderizza la griglia percentuale della retention. |
| `classes/local/report_timeline_view.php:436` | `retention_paths` | Raggruppa i bin retention visibili in percorsi contigui separati dai gap privacy. |
| `classes/local/report_timeline_view.php:470` | `retention_paths_markup` | Renderizza percorsi, punti e tooltip accessibili della retention. |
| `classes/local/report_view.php:43` | `analytics_methodology` | Renderizza la spiegazione espandibile di calcoli e privacy Analytics. |
| `classes/local/report_view.php:105` | `privacy_alert` | Renderizza l'avviso privacy specifico del dataset Analytics. |
| `classes/local/report_view.php:132` | `analytics_download` | Renderizza il selettore di download della tabella Analytics. |
| `classes/local/resume_storage.php:39` | `key` | Implementa `key` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `classes/local/teacher_analytics.php:37` | `accessible_courses` | Callable PHP `accessible_courses`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/teacher_analytics.php:80` | `dashboard_rows` | Callable PHP `dashboard_rows`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/teacher_analytics.php:127` | `activity_options` | Callable PHP `activity_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/teacher_analytics.php:159` | `group_options` | Callable PHP `group_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/teacher_analytics.php:183` | `period_bounds` | Callable PHP `period_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:44` | `file_options` | Callable PHP `file_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:59` | `save_files` | Callable PHP `save_files`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:96` | `transcript_tracks` | Restituisce soltanto le tracce dell'area trascrizioni dedicata. |
| `classes/local/timed_text.php:126` | `transcript_tracks_with_legacy_fallback` | Preferisce le trascrizioni dedicate, poi legge la vecchia area sottotitoli. |
| `classes/local/timed_text.php:159` | `chapter_source` | Restituisce soltanto la sorgente dell'area capitoli dedicata. |
| `classes/local/timed_text.php:181` | `chapter_source_with_legacy_fallback` | Preferisce la sorgente capitoli dedicata, poi legge la vecchia area sottotitoli. |
| `classes/local/timed_text.php:206` | `language_from_filename` | Callable PHP `language_from_filename`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:224` | `is_valid_vtt_content` | Callable PHP `is_valid_vtt_content`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:239` | `area_files` | Callable PHP `area_files`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:259` | `file_url` | Callable PHP `file_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/timed_text.php:277` | `language_label` | Callable PHP `language_label`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:57` | `current_state_snapshot` | Callable PHP `current_state_snapshot`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:76` | `normalise_interval` | Callable PHP `normalise_interval`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:96` | `decode_intervals` | Callable PHP `decode_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:121` | `normalise_decoded_interval` | Valida e normalizza un intervallo di riproduzione decodificato senza modificare gli intervalli ammessi. |
| `classes/local/tracker.php:139` | `encode_intervals` | Callable PHP `encode_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:149` | `merge_intervals` | Callable PHP `merge_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:176` | `cap_intervals` | Callable PHP `cap_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:199` | `simplify_intervals` | Callable PHP `simplify_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:222` | `covered_seconds` | Callable PHP `covered_seconds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:243` | `normalise_start_boundary` | Callable PHP `normalise_start_boundary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:267` | `normalise_natural_end` | Callable PHP `normalise_natural_end`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:285` | `reaction_counts` | Callable PHP `reaction_counts`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:327` | `invalidate_reactioncountscache` | Callable PHP `invalidate_reactioncountscache`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:348` | `has_watched_videotime` | Callable PHP `has_watched_videotime`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:404` | `has_watched_videotime_any_session` | Funzione/metodo PHP nominato `has_watched_videotime_any_session`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/tracker.php:473` | `completion_satisfied` | Callable PHP `completion_satisfied`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:519` | `interaction_timestamp_allowed` | Funzione/metodo PHP nominato `interaction_timestamp_allowed`; vedere DocBlock e chiamanti per il contratto corrente. |
| `classes/local/tracker.php:545` | `create_default_state` | Callable PHP `create_default_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:583` | `advance_server_credit_budget` | Callable PHP `advance_server_credit_budget`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:641` | `same_segment_request` | Callable PHP `same_segment_request`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:661` | `begin_playback` | Callable PHP `begin_playback`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:758` | `forward_interval_allowed` | Callable PHP `forward_interval_allowed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:791` | `update_state` | Callable PHP `update_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:1036` | `update_moodle_completion_if_changed` | Callable PHP `update_moodle_completion_if_changed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:1060` | `aggregate_segments` | Callable PHP `aggregate_segments`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:1099` | `recover_and_rebuild_state` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `classes/local/tracker.php:1130` | `rebuild_state_from_segments` | Callable PHP `rebuild_state_from_segments`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/tracker.php:1217` | `refresh_completion` | Callable PHP `refresh_completion`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/local/video_source_policy.php:39` | `is_enabled` | Verifica se la sorgente implementata è abilitata nel sito. |
| `classes/local/video_source_policy.php:52` | `require_enabled` | Rifiuta sorgenti disabilitate o non supportate prima degli effetti. |
| `classes/local/video_source_policy.php:75` | `options` | Filtra le sorgenti e conserva il valore disabilitato esistente. |
| `classes/local/video_source_policy.php:93` | `usage_counts` | Conta le attività per sorgente nella pagina amministrativa. |
| `classes/privacy/event_exporter.php:44` | `export` | Esporta sei categorie di interazioni in blocchi limitati. |
| `classes/privacy/event_exporter.php:86` | `prepare_event` | Trasforma gli eventi ed elimina gli identificatori interni. |
| `classes/privacy/event_exporter.php:110` | `category` | Sceglie la categoria originale di reazioni, note o segnalibri. |
| `classes/privacy/event_exporter.php:129` | `write_chunk` | Scrive il percorso tradotto e i dati della categoria. |
| `classes/privacy/exporter.php:38` | `format_interval_second` | Formatta i secondi del video in MM:SS. |
| `classes/privacy/exporter.php:48` | `export_user_data` | Delega le sezioni dell’export autorizzato nello stesso ordine. |
| `classes/privacy/exporter.php:72` | `export_state` | Esporta lo stato con date e intervalli leggibili. |
| `classes/privacy/exporter.php:116` | `format_intervals` | Formatta gli intervalli validi e i messaggi di ripiego. |
| `classes/privacy/exporter.php:149` | `has_interval_bounds` | Verifica i due estremi numerici prima di formattare l’intervallo. |
| `classes/privacy/exporter.php:160` | `export_segments` | Esporta i segmenti visti in blocchi da 500. |
| `classes/privacy/exporter.php:216` | `export_integrity` | Esporta i segnali di integrità in blocchi da 500. |
| `classes/privacy/exporter.php:264` | `export_acknowledgements` | Esporta lo storico delle prese visione. |
| `classes/privacy/provider.php:44` | `get_metadata` | Callable PHP `get_metadata`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:141` | `add_external_location_metadata` | Dichiara i metadati dei servizi esterni YouTube e Vimeo dopo le tabelle database del plugin. |
| `classes/privacy/provider.php:175` | `get_contexts_for_userid` | Callable PHP `get_contexts_for_userid`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:212` | `get_users_in_context` | Callable PHP `get_users_in_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:245` | `export_user_data` | Callable PHP `export_user_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:259` | `delete_data_for_all_users_in_context` | Callable PHP `delete_data_for_all_users_in_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:272` | `delete_data_for_user` | Callable PHP `delete_data_for_user`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:284` | `delete_data_for_users` | Callable PHP `delete_data_for_users`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/privacy/provider.php:297` | `delete_records_for_users_in_context` | Callable PHP `delete_records_for_users_in_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/task/cleanup_task.php:38` | `get_name` | Callable PHP `get_name`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `classes/task/cleanup_task.php:45` | `execute` | Callable PHP `execute`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `db/install.php:30` | `xmldb_videolearningtool_install` | Funzione/metodo PHP nominato `xmldb_videolearningtool_install`; vedere DocBlock e chiamanti per il contratto corrente. |
| `db/repairlib.php:45` | `videolearningtool_repair_preproduction_gradebook_rows` | Funzione/metodo PHP nominato `videolearningtool_repair_preproduction_gradebook_rows`; vedere DocBlock e chiamanti per il contratto corrente. |
| `db/repairlib.php:126` | `videolearningtool_repair_preproduction_grade_item_has_canonical_context` | Verifica istanza, corso, contesto del modulo e numero prima della riparazione delle voci di valutazione. |
| `db/repairlib.php:152` | `videolearningtool_repair_preproduction_merge_grade_grades` | Funzione/metodo PHP nominato `videolearningtool_repair_preproduction_merge_grade_grades`; vedere DocBlock e chiamanti per il contratto corrente. |
| `db/repairlib.php:182` | `videolearningtool_repair_preproduction_delete_grade_items` | Funzione/metodo PHP nominato `videolearningtool_repair_preproduction_delete_grade_items`; vedere DocBlock e chiamanti per il contratto corrente. |
| `db/uninstall.php:38` | `xmldb_videolearningtool_uninstall` | Pulizia uninstall prima del core: grade item canonici/malformati e completion nativa circoscritta, anche senza grade item. |
| `db/uninstall.php:90` | `videolearningtool_uninstall_delete_completion` | Elimina la completion nativa solo dei course module appartenenti al modulo Video Learning Tool registrato; senza identità non cancella. |
| `db/uninstall.php:122` | `videolearningtool_uninstall_has_canonical_grade_context` | Verifica riferimenti ad attività e modulo corso prima della rimozione di una voce tramite Grade API. |
| `db/upgrade.php:34` | `xmldb_videolearningtool_upgrade` | Callable PHP `xmldb_videolearningtool_upgrade`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:38` | `videolearningtool_supports` | Callable PHP `videolearningtool_supports`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:64` | `videolearningtool_whitelist_record` | Callable PHP `videolearningtool_whitelist_record`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:87` | `videolearningtool_add_instance` | Callable PHP `videolearningtool_add_instance`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:141` | `videolearningtool_update_instance` | Callable PHP `videolearningtool_update_instance`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:218` | `videolearningtool_process_forum_fields` | Callable PHP `videolearningtool_process_forum_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:237` | `videolearningtool_process_acknowledgement_fields` | Callable PHP `videolearningtool_process_acknowledgement_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:264` | `videolearningtool_process_video_fields` | Callable PHP `videolearningtool_process_video_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:306` | `videolearningtool_process_playbackspeeds_field` | Callable PHP `videolearningtool_process_playbackspeeds_field`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:348` | `videolearningtool_save_uploaded_video` | Callable PHP `videolearningtool_save_uploaded_video`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:369` | `videolearningtool_delete_upload_source_files` | Callable PHP `videolearningtool_delete_upload_source_files`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:386` | `videolearningtool_get_upload_url` | Callable PHP `videolearningtool_get_upload_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:418` | `videolearningtool_get_module_context_from_data` | Callable PHP `videolearningtool_get_module_context_from_data`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:441` | `videolearningtool_save_poster_image` | Callable PHP `videolearningtool_save_poster_image`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:474` | `videolearningtool_is_valid_reaction_icon_class` | Callable PHP `videolearningtool_is_valid_reaction_icon_class`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:507` | `videolearningtool_build_reaction_definition_record` | Prepara il record di una reazione e normalizza l’icona prima della transazione database. |
| `lib.php:560` | `videolearningtool_apply_reaction_icon_file_operations` | Esegue le operazioni sulle icone dopo il commit delle definizioni delle reazioni. |
| `lib.php:598` | `videolearningtool_queue_reaction_icon_file_operation` | Accoda le operazioni file solo se esiste una bozza o se la reazione abbandona un’icona caricata. |
| `lib.php:627` | `videolearningtool_save_reaction_definitions` | Callable PHP `videolearningtool_save_reaction_definitions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:705` | `videolearningtool_user_outline` | Callable PHP `videolearningtool_user_outline`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:734` | `videolearningtool_user_complete` | Callable PHP `videolearningtool_user_complete`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:775` | `videolearningtool_extend_settings_navigation` | Callable PHP `videolearningtool_extend_settings_navigation`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:805` | `videolearningtool_extend_navigation_course` | Callable PHP `videolearningtool_extend_navigation_course`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:838` | `videolearningtool_get_html5controls` | Callable PHP `videolearningtool_get_html5controls`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:854` | `videolearningtool_process_html5controls_field` | Callable PHP `videolearningtool_process_html5controls_field`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:896` | `videolearningtool_process_player_behavior_fields` | Callable PHP `videolearningtool_process_player_behavior_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:934` | `videolearningtool_get_player_width` | Callable PHP `videolearningtool_get_player_width`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:949` | `videolearningtool_get_rewind_step` | Callable PHP `videolearningtool_get_rewind_step`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:970` | `videolearningtool_get_fastforward_step` | Callable PHP `videolearningtool_get_fastforward_step`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:991` | `videolearningtool_get_vtt_url` | Callable PHP `videolearningtool_get_vtt_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1014` | `videolearningtool_process_captions_fields` | Callable PHP `videolearningtool_process_captions_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1057` | `videolearningtool_process_grade_fields` | Callable PHP `videolearningtool_process_grade_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1085` | `videolearningtool_grade_item_update` | Callable PHP `videolearningtool_grade_item_update`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1159` | `videolearningtool_update_grades` | Callable PHP `videolearningtool_update_grades`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1171` | `videolearningtool_set_user_grade` | Callable PHP `videolearningtool_set_user_grade`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1188` | `videolearningtool_get_user_grade` | Callable PHP `videolearningtool_get_user_grade`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1214` | `videolearningtool_get_poster_url` | Callable PHP `videolearningtool_get_poster_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1254` | `videolearningtool_delete_user_progress` | Callable PHP `videolearningtool_delete_user_progress`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1286` | `videolearningtool_grade_item_delete` | Callable PHP `videolearningtool_grade_item_delete`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1307` | `videolearningtool_delete_instance` | Callable PHP `videolearningtool_delete_instance`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1363` | `videolearningtool_get_coursemodule_info` | Callable PHP `videolearningtool_get_coursemodule_info`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1390` | `videolearningtool_view` | Callable PHP `videolearningtool_view`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1416` | `videolearningtool_get_completion_state` | Funzione/metodo PHP nominato `videolearningtool_get_completion_state`; vedere DocBlock e chiamanti per il contratto corrente. |
| `lib.php:1454` | `videolearningtool_get_completion_active_rule_descriptions` | Callable PHP `videolearningtool_get_completion_active_rule_descriptions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1486` | `videolearningtool_update_completion_for_user` | Callable PHP `videolearningtool_update_completion_for_user`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1505` | `videolearningtool_reset_userdata` | Callback canonico Moodle del reset corso: delega all’implementazione conservata senza cambiare opzione esplicita o scope dati. |
| `lib.php:1515` | `videolearningtool_reset_course_userdata` | Implementazione reset corso conservata per callback canonico e chiamanti diretti; rispetta flag esplicito e scope corso esistenti. |
| `lib.php:1564` | `videolearningtool_reset_course_form_definition` | Callable PHP `videolearningtool_reset_course_form_definition`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1584` | `videolearningtool_reset_course_form_defaults` | Callable PHP `videolearningtool_reset_course_form_defaults`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1600` | `videolearningtool_resize_reaction_icon` | Callable PHP `videolearningtool_resize_reaction_icon`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1690` | `videolearningtool_pluginfile_area_available` | Verifica sorgente e impostazioni del testo temporizzato prima della ricerca del file. |
| `lib.php:1715` | `videolearningtool_pluginfile_timed_text_available` | Controlla le impostazioni di trascrizioni e capitoli prima di servire i file. |
| `lib.php:1739` | `videolearningtool_pluginfile_find_file` | Risolve il file dopo i controlli di accesso, rifiutando percorsi mancanti e directory. |
| `lib.php:1761` | `videolearningtool_pluginfile_content_allowed` | Valida estensioni, MIME delle immagini e MIME, dimensioni e contenuto WebVTT. |
| `lib.php:1804` | `videolearningtool_pluginfile_send_media` | Applica regole di download e cache al file verificato. |
| `lib.php:1831` | `videolearningtool_pluginfile` | Callable PHP `videolearningtool_pluginfile`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `lib.php:1877` | `videolearningtool_recalculation_userids` | Individua i learner con dati di tracciamento nelle stesse quattro tabelle di attività. |
| `lib.php:1934` | `videolearningtool_recalculate_all_states` | Callable PHP `videolearningtool_recalculate_all_states`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:40` | `videolearningtool_get_config_int` | Callable PHP `videolearningtool_get_config_int`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:64` | `videolearningtool_parse_https_media_url` | Normalizza un URL multimediale HTTPS assoluto prima della validazione specifica di host e percorso del provider. |
| `locallib.php:92` | `videolearningtool_normalise_youtube_video_id` | Accetta soltanto un identificatore YouTube scalare di 11 caratteri con l'alfabeto del provider. |
| `locallib.php:104` | `videolearningtool_extract_videoid` | Callable PHP `videolearningtool_extract_videoid`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:142` | `videolearningtool_extract_vimeo_id` | Callable PHP `videolearningtool_extract_vimeo_id`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:174` | `videolearningtool_get_playback_speeds` | Callable PHP `videolearningtool_get_playback_speeds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:194` | `videolearningtool_normalise_playback_speeds` | Callable PHP `videolearningtool_normalise_playback_speeds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:215` | `videolearningtool_effective_playback_rate_cap` | Callable PHP `videolearningtool_effective_playback_rate_cap`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:232` | `videolearningtool_cap_playback_speeds` | Callable PHP `videolearningtool_cap_playback_speeds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:247` | `videolearningtool_ensure_normal_playback_speed` | Callable PHP `videolearningtool_ensure_normal_playback_speed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:268` | `videolearningtool_get_tracking_playback_speeds` | Funzione/metodo PHP nominato `videolearningtool_get_tracking_playback_speeds`; vedere DocBlock e chiamanti per il contratto corrente. |
| `locallib.php:291` | `videolearningtool_get_max_playback_rate` | Callable PHP `videolearningtool_get_max_playback_rate`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:305` | `videolearningtool_playback_speed_field_name` | Returns a playback checkbox name that PHP preserves when parsing a browser POST. |
| `locallib.php:314` | `videolearningtool_get_site_playback_speeds` | Callable PHP `videolearningtool_get_site_playback_speeds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:333` | `videolearningtool_format_seconds` | Callable PHP `videolearningtool_format_seconds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:351` | `videolearningtool_format_video_timestamp` | Callable PHP `videolearningtool_format_video_timestamp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:371` | `videolearningtool_parse_video_timestamp` | Callable PHP `videolearningtool_parse_video_timestamp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:405` | `videolearningtool_parse_report_timestamp` | Callable PHP `videolearningtool_parse_report_timestamp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:425` | `videolearningtool_build_required_reaction_notice` | Callable PHP `videolearningtool_build_required_reaction_notice`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:446` | `videolearningtool_get_reactions` | Callable PHP `videolearningtool_get_reactions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:469` | `videolearningtool_get_all_reactions` | Restituisce tutte le definizioni di reazione, comprese le righe soft-deleted richieste dalle operazioni lifecycle. |
| `locallib.php:490` | `videolearningtool_reaction_icon_url` | Callable PHP `videolearningtool_reaction_icon_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:530` | `videolearningtool_render_reaction_icon` | Callable PHP `videolearningtool_render_reaction_icon`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:573` | `videolearningtool_get_fallback_reaction_emoji_catalog` | Callable PHP `videolearningtool_get_fallback_reaction_emoji_catalog`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:607` | `videolearningtool_get_moodle_reaction_emoji_catalog` | Callable PHP `videolearningtool_get_moodle_reaction_emoji_catalog`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:632` | `videolearningtool_parse_moodle_reaction_emoji_source` | Callable PHP `videolearningtool_parse_moodle_reaction_emoji_source`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:672` | `videolearningtool_get_reaction_icon_catalog` | Callable PHP `videolearningtool_get_reaction_icon_catalog`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:718` | `videolearningtool_get_reaction_icon_suggestions` | Callable PHP `videolearningtool_get_reaction_icon_suggestions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:736` | `videolearningtool_reaction_icon_datalist` | Callable PHP `videolearningtool_reaction_icon_datalist`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:763` | `videolearningtool_reaction_icon_picker` | Callable PHP `videolearningtool_reaction_icon_picker`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:808` | `videolearningtool_reaction_icon_picker_header` | Callable PHP `videolearningtool_reaction_icon_picker_header`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:844` | `videolearningtool_reaction_icon_picker_tabs` | Callable PHP `videolearningtool_reaction_icon_picker_tabs`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:868` | `videolearningtool_reaction_icon_picker_body` | Callable PHP `videolearningtool_reaction_icon_picker_body`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:921` | `videolearningtool_get_all_presets` | Callable PHP `videolearningtool_get_all_presets`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:935` | `videolearningtool_save_presets` | Callable PHP `videolearningtool_save_presets`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:945` | `videolearningtool_get_preset_select_options` | Callable PHP `videolearningtool_get_preset_select_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:960` | `videolearningtool_get_all_presets_for_js` | Callable PHP `videolearningtool_get_all_presets_for_js`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:976` | `videolearningtool_require_preset_amd` | Callable PHP `videolearningtool_require_preset_amd`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:992` | `videolearningtool_optional_iso_date_param` | Callable PHP `videolearningtool_optional_iso_date_param`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1003` | `videolearningtool_get_compatible_forum_types` | Callable PHP `videolearningtool_get_compatible_forum_types`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1013` | `videolearningtool_get_compatible_forums` | Callable PHP `videolearningtool_get_compatible_forums`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1040` | `videolearningtool_get_compatible_forum_options` | Callable PHP `videolearningtool_get_compatible_forum_options`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1067` | `videolearningtool_is_compatible_forum` | Callable PHP `videolearningtool_is_compatible_forum`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1083` | `videolearningtool_build_forum_subject` | Callable PHP `videolearningtool_build_forum_subject`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `locallib.php:1112` | `videolearningtool_build_replay_url` | Callable PHP `videolearningtool_build_replay_url`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:47` | `definition` | Callable PHP `definition`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:246` | `apply_default_section_expansion` | Callable PHP `apply_default_section_expansion`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:284` | `require_filepicker_accept_filter` | Callable PHP `require_filepicker_accept_filter`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:330` | `add_reaction_elements` | Callable PHP `add_reaction_elements`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:367` | `get_reaction_repeat_count` | Callable PHP `get_reaction_repeat_count`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:395` | `add_completion_rules` | Callable PHP `add_completion_rules`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:464` | `completion_rule_enabled` | Callable PHP `completion_rule_enabled`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:476` | `data_preprocessing` | Callable PHP `data_preprocessing`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:575` | `draft_area_contains_only_reaction_images` | Callable PHP `draft_area_contains_only_reaction_images`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:611` | `draft_area_contains_only_vtt` | Callable PHP `draft_area_contains_only_vtt`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:642` | `source_errors` | Callable PHP `source_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:666` | `youtube_source_errors` | Callable PHP `youtube_source_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:679` | `vimeo_source_errors` | Callable PHP `vimeo_source_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:692` | `upload_source_errors` | Callable PHP `upload_source_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:711` | `timed_text_errors` | Callable PHP `timed_text_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:736` | `timed_text_draft_errors` | Callable PHP `timed_text_draft_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:761` | `timed_text_required_errors` | Callable PHP `timed_text_required_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:789` | `reaction_file_icon_errors` | Callable PHP `reaction_file_icon_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:827` | `existing_reaction_icon_file` | Callable PHP `existing_reaction_icon_file`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:850` | `forum_errors` | Callable PHP `forum_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:871` | `reaction_errors` | Callable PHP `reaction_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:895` | `reaction_row_errors` | Callable PHP `reaction_row_errors`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `mod_form.php:949` | `validation` | Callable PHP `validation`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `reports_course.php:35` | `videolearningtool_course_report_count_cell` | Callable PHP `videolearningtool_course_report_count_cell`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `reports_course.php:46` | `videolearningtool_course_report_percentage_cell` | Callable PHP `videolearningtool_course_report_percentage_cell`; renderizza la percentuale aggregata in forma testuale. |
| `reports_course.php:65` | `videolearningtool_course_report_percentage_bar_cell` | Callable PHP `videolearningtool_course_report_percentage_bar_cell`; renderizza la percentuale aggregata con barra compatta accessibile. |
| `reports_course.php:88` | `videolearningtool_course_report_drop_cell` | Callable PHP `videolearningtool_course_report_drop_cell`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/accessibility_contract_test.php:35` | `test_chapter_buttons_have_visible_keyboard_focus_contract` | Callable PHP `test_chapter_buttons_have_visible_keyboard_focus_contract`; verifica focus tastiera esplicito e stili capitolo in colori forzati. |
| `tests/accessibility_contract_test.php:50` | `test_chapter_navigation_keeps_native_button_semantics` | Callable PHP `test_chapter_navigation_keeps_native_button_semantics`; verifica semantica button nativa e label accessibili dei capitoli. |
| `tests/acknowledgement_test.php:39` | `test_statement_hash_versions_the_statement_content` | Callable PHP `test_statement_hash_versions_the_statement_content`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:61` | `test_current_record_rejects_superseded_statement_versions` | Callable PHP `test_current_record_rejects_superseded_statement_versions`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:98` | `test_video_end_requirement_uses_persisted_intervals` | Callable PHP `test_video_end_requirement_uses_persisted_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:144` | `test_progress_snapshot_uses_unique_coverage` | Callable PHP `test_progress_snapshot_uses_unique_coverage`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:162` | `test_video_end_requires_teacher_configured_duration` | Callable PHP `test_video_end_requires_teacher_configured_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:187` | `test_enabled_state_requires_nonempty_visible_text` | Callable PHP `test_enabled_state_requires_nonempty_visible_text`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:207` | `test_analytics_summary_supports_exact_single_user_reporting` | Funzione/metodo PHP nominato `test_analytics_summary_supports_exact_single_user_reporting`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/acknowledgement_test.php:225` | `test_analytics_summary_preserves_legacy_and_privacy_rules` | Callable PHP `test_analytics_summary_preserves_legacy_and_privacy_rules`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/acknowledgement_test.php:255` | `test_analytics_summary_preserves_empty_and_repeat_user_boundaries` | Verifica risultati vuoti, utenti non validi, utenti ripetuti e mascheramento privacy. |
| `tests/activity_settings_restore_test.php:35` | `setUp` | Load the native controllers and real form callbacks on an isolated test site. |
| `tests/activity_settings_restore_test.php:51` | `test_duplicate_preserves_all_settings_without_copying_owned_notes` | Actual single-activity duplication preserves every scalar setting and the same-course Forum. |
| `tests/activity_settings_restore_test.php:88` | `test_course_restore_remaps_a_later_forum_without_user_data` | A Forum created after Video Learning Tool must be resolved after the complete course restore. |
| `tests/activity_settings_restore_test.php:101` | `test_activity_restore_into_another_course_disables_an_omitted_forum` | An omitted Forum from another course cannot be rebound by its original numeric id. |
| `tests/activity_settings_restore_test.php:110` | `test_record_update_preserves_playback_csv_and_control_preferences` | Saving a stored activity record does not erase scalar checkbox preferences. |
| `tests/activity_settings_restore_test.php:130` | `test_fractional_speed_names_survive_php_post_parsing_and_quickform_export` | Real PHP query parsing and QuickForm must agree on fractional-rate field names and unchecked values. |
| `tests/activity_settings_restore_test.php:169` | `fixture` | Create an already configured activity, followed by its linked Forum. |
| `tests/activity_settings_restore_test.php:200` | `roundtrip` | Execute native backup/restore controllers with configuration-only activity or course backups. |
| `tests/activity_settings_restore_test.php:246` | `assert_settings` | Compare every saved scalar except the fields Moodle deliberately assigns to the copy. |
| `tests/admin_settings_test.php:40` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/admin_settings_test.php:50` | `test_nonnegative_int_validation_accepts_zero_and_rejects_invalid_values` | Callable PHP `test_nonnegative_int_validation_accepts_zero_and_rejects_invalid_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/admin_settings_test.php:63` | `test_int_range_validation_enforces_configured_bounds` | Callable PHP `test_int_range_validation_enforces_configured_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/admin_settings_test.php:76` | `test_unlimited_retention_requires_explicit_confirmation` | Callable PHP `test_unlimited_retention_requires_explicit_confirmation`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/admin_settings_test.php:99` | `test_retention_transition_is_persisted_after_confirmation` | Callable PHP `test_retention_transition_is_persisted_after_confirmation`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/ajax_contract_test.php:35` | `test_ajax_service_allowlist_matches_declared_services` | Callable PHP `test_ajax_service_allowlist_matches_declared_services`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/ajax_contract_test.php:65` | `test_static_amd_api_calls_are_declared` | Callable PHP `test_static_amd_api_calls_are_declared`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/ajax_contract_test.php:94` | `test_sesskey_is_checked_before_context_loading` | Verifica che ogni endpoint AJAX dichiarato usi il caricamento contesto previsto dopo il controllo sesskey. |
| `tests/ajax_contract_test.php:134` | `test_segment_rate_validation_uses_tracking_speed_contract` | Funzione/metodo PHP nominato `test_segment_rate_validation_uses_tracking_speed_contract`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:144` | `test_interaction_progress_flushes_do_not_swallow_ajax_failures` | Funzione/metodo PHP nominato `test_interaction_progress_flushes_do_not_swallow_ajax_failures`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:159` | `test_personal_items_capture_the_click_time` | Test di regressione per i tempi del video e la copertura certificata. |
| `tests/ajax_contract_test.php:173` | `test_blocked_forward_seek_persists_frontier_before_rollback` | Funzione/metodo PHP nominato `test_blocked_forward_seek_persists_frontier_before_rollback`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:209` | `test_forum_timestamp_waits_for_progress_flush` | Funzione/metodo PHP nominato `test_forum_timestamp_waits_for_progress_flush`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:237` | `test_progress_ui_preserves_monotonic_percentage` | Funzione/metodo PHP nominato `test_progress_ui_preserves_monotonic_percentage`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:249` | `test_blocked_forward_seek_shows_policy_notice` | Funzione/metodo PHP nominato `test_blocked_forward_seek_shows_policy_notice`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:269` | `test_status_alert_uses_single_bootstrap_close_icon` | Funzione/metodo PHP nominato `test_status_alert_uses_single_bootstrap_close_icon`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:280` | `test_compact_player_notices_keep_close_button_in_flow` | Funzione/metodo PHP nominato `test_compact_player_notices_keep_close_button_in_flow`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:308` | `test_resume_respects_server_validated_frontier` | Funzione/metodo PHP nominato `test_resume_respects_server_validated_frontier`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:323` | `test_closed_segment_keeps_wallclock_start_for_ajax` | Funzione/metodo PHP nominato `test_closed_segment_keeps_wallclock_start_for_ajax`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:349` | `test_seek_closes_segment_at_known_pre_seek_boundary` | Funzione/metodo PHP nominato `test_seek_closes_segment_at_known_pre_seek_boundary`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:372` | `test_interactions_use_safe_time_during_blocked_seek` | Funzione/metodo PHP nominato `test_interactions_use_safe_time_during_blocked_seek`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/ajax_contract_test.php:386` | `test_reaction_runtime_contract_contains_no_raw_html_field` | Callable PHP `test_reaction_runtime_contract_contains_no_raw_html_field`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/ajax_contract_test.php:400` | `test_interaction_writes_use_policy_aware_timestamp_validation` | Funzione/metodo PHP nominato `test_interaction_writes_use_policy_aware_timestamp_validation`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_performance_contract_test.php:35` | `test_teacher_activity_options_use_lightweight_modinfo_path` | Funzione/metodo PHP nominato `test_teacher_activity_options_use_lightweight_modinfo_path`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_performance_contract_test.php:52` | `test_course_dashboard_batches_event_summaries_and_group_scope` | Funzione/metodo PHP nominato `test_course_dashboard_batches_event_summaries_and_group_scope`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_performance_contract_test.php:71` | `test_course_dashboard_batches_state_and_period_reads` | Funzione/metodo PHP nominato `test_course_dashboard_batches_state_and_period_reads`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_scope_test.php:38` | `test_matching_scope_api_delegates_to_focused_service` | Verifica delega e confini matcher rilevanti per la sicurezza. |
| `tests/analytics_scope_test.php:57` | `test_matcher_preserves_source_specific_identity_contracts` | Verifica gli stadi candidati per id provider, hash upload e URL canonico. |
| `tests/analytics_scope_test.php:86` | `test_matcher_orders_current_instance_first_deterministically` | Verifica l’ordine stabile corrente/corso/nome/id. |
| `tests/analytics_scope_test.php:102` | `test_provider_identity_uses_exact_video_id` | Verifica l’identità esatta per id provider. |
| `tests/analytics_scope_test.php:121` | `test_external_url_identity_is_normalised` | Verifica l’identità URL esterna canonica. |
| `tests/analytics_scope_test.php:148` | `test_effective_groupmode_satisfies_moodle_course_module_contract` | Verifica il contratto Moodle di group mode del course-module sintetico. |
| `tests/analytics_table_export_test.php:34` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_table_export_test.php:42` | `test_rows_match_accessible_table_privacy_rules` | Callable PHP `test_rows_match_accessible_table_privacy_rules`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_table_export_test.php:81` | `test_rows_mark_unavailable_replay_metrics` | Callable PHP `test_rows_mark_unavailable_replay_metrics`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_table_export_test.php:100` | `test_export_rows_include_acknowledgement_summary` | Callable PHP `test_export_rows_include_acknowledgement_summary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_table_export_test.php:138` | `test_export_rows_include_event_summaries_with_privacy_masking` | Funzione/metodo PHP nominato `test_export_rows_include_event_summaries_with_privacy_masking`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_table_export_test.php:196` | `test_export_rows_preserve_combined_column_alignment` | Protegge larghezza, ordine e valori delle righe combinate timeline, eventi e prese visione. |
| `tests/analytics_test.php:36` | `test_bin_size_is_normalised_for_duration` | Callable PHP `test_bin_size_is_normalised_for_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:45` | `test_build_separates_unique_and_repeated_viewing` | Callable PHP `test_build_separates_unique_and_repeated_viewing`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:72` | `test_build_streams_user_boundaries_and_ignores_invalid_intervals` | Callable PHP `test_build_streams_user_boundaries_and_ignores_invalid_intervals`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:95` | `test_build_with_zero_duration_does_not_consume_segments` | Callable PHP `test_build_with_zero_duration_does_not_consume_segments`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:113` | `test_exact_reporting_threshold_preserves_single_user_aggregates` | Funzione/metodo PHP nominato `test_exact_reporting_threshold_preserves_single_user_aggregates`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/analytics_test.php:160` | `test_privacy_threshold_masks_small_values` | Callable PHP `test_privacy_threshold_masks_small_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:211` | `test_privacy_threshold_keeps_zero_intervals_visible` | Callable PHP `test_privacy_threshold_keeps_zero_intervals_visible`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:240` | `test_privacy_threshold_keeps_total_when_only_replays_are_suppressed` | Callable PHP `test_privacy_threshold_keeps_total_when_only_replays_are_suppressed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:264` | `test_reaction_cluster_limit_is_reported` | Callable PHP `test_reaction_cluster_limit_is_reported`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:291` | `test_reaction_clusters_apply_student_threshold` | Callable PHP `test_reaction_clusters_apply_student_threshold`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:315` | `test_reaction_clusters_retain_stable_keys_and_reject_invalid_events` | Callable PHP `test_reaction_clusters_retain_stable_keys_and_reject_invalid_events`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:336` | `test_reaction_clusters_use_stable_reaction_keys` | Callable PHP `test_reaction_clusters_use_stable_reaction_keys`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:389` | `test_reaction_privacy_is_independent_from_viewing_privacy` | Callable PHP `test_reaction_privacy_is_independent_from_viewing_privacy`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:417` | `test_group_scope_restriction_uses_effective_activity_mode` | Callable PHP `test_group_scope_restriction_uses_effective_activity_mode`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:427` | `test_reaction_summary_masks_small_populations` | Callable PHP `test_reaction_summary_masks_small_populations`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:448` | `test_build_from_states_recovers_unique_viewers` | Callable PHP `test_build_from_states_recovers_unique_viewers`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/analytics_test.php:468` | `test_resolve_duration_uses_best_persisted_source` | Callable PHP `test_resolve_duration_uses_best_persisted_source`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/backup_structure_contract_test.php:35` | `test_structure_hook_delegates_to_ordered_stages` | Verifica l'orchestrazione ordinata della struttura di backup. |
| `tests/backup_structure_contract_test.php:64` | `test_user_data_sources_keep_privacy_boundaries` | Verifica filtri e annotazioni dei dati utente conservabili. |
| `tests/backup_structure_contract_test.php:80` | `test_activity_and_file_contracts_remain_complete` | Verifica tabelle sorgente, mapping Forum e aree file. |
| `tests/backup_structure_contract_test.php:106` | `source` | Legge il sorgente canonico della struttura di backup per le asserzioni contrattuali. |
| `tests/behat/behat_mod_videolearningtool.php:46` | `i_store_a_videolearningtool_browser_resume_hint` | Implementa `i_store_a_videolearningtool_browser_resume_hint` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/behat/behat_mod_videolearningtool.php:71` | `i_restore_stale_videolearningtool_browser_hints_before_opening` | Prepara suggerimenti browser residui prima del player successivo, conservando i metadati cache Moodle. |
| `tests/behat/behat_mod_videolearningtool.php:97` | `the_videolearningtool_browser_resume_key_belongs_to_a_different_learner` | Implementa `the_videolearningtool_browser_resume_key_belongs_to_a_different_learner` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/behat/behat_mod_videolearningtool.php:126` | `i_request_the_videolearningtool_report_for_forbidden_learner` | Verifica la risposta invaliduser esatta senza dati studente e ripristina il report autorizzato prima dei normali controlli errori. |
| `tests/behat/behat_mod_videolearningtool.php:156` | `the_videolearningtool_report_shows_only_learner` | Verifica id studente selezionato e una sola riga di progresso corrispondente, indipendentemente dalle opzioni disponibili. |
| `tests/behat/behat_mod_videolearningtool.php:187` | `the_videolearningtool_learner_tracking_policy_is` | Legge l’interruttore di tracking effettivo della pagina per anteprima docente e partecipazione studente. |
| `tests/behat/behat_mod_videolearningtool.php:207` | `preview_creates_no_learner_tracking` | Legge segmenti/stato del plugin e completamento nativo per escludere evidenze studente dall’anteprima docente. |
| `tests/behat/behat_mod_videolearningtool.php:231` | `i_open_the_videolearningtool_report_for_learner` | Visita il report reale con gli id delle fixture, comprese richieste intenzionali fuori scope. |
| `tests/behat/behat_mod_videolearningtool.php:250` | `the_videolearningtool_report_learner_choices_are` | Confronta gli id delle opzioni report effettivamente renderizzate con l’insieme esatto degli studenti attesi. |
| `tests/behat/behat_mod_videolearningtool.php:284` | `i_request_videolearningtool_playback_rate` | Richiede tramite media/SDK una velocità selezionata oppure una prova esplicita oltre il tetto. |
| `tests/behat/behat_mod_videolearningtool.php:308` | `the_videolearningtool_playback_rate_is` | Osserva la velocità effettiva media/SDK, inclusi i risultati asincroni Vimeo. |
| `tests/behat/behat_mod_videolearningtool.php:331` | `the_videolearningtool_player_reaches_its_natural_end` | Attende la fine naturale della fixture da 60 secondi senza seek o alterazioni dell’orologio. |
| `tests/behat/behat_mod_videolearningtool.php:349` | `an_accepted_end_closes_playback` | Legge fine accettata e credito chiuso e conserva la copertura ottenuta dal browser per verificare il replay. |
| `tests/behat/behat_mod_videolearningtool.php:396` | `replaying_watched_footage_adds_no_coverage` | Legge un nuovo ciclo replay accettato e verifica copertura unica e completamento invariati. |
| `tests/behat/behat_mod_videolearningtool.php:433` | `browser_activity_conditions` | Risolve lo scope esatto utente/attività/modulo corso per asserzioni browser in sola lettura. |
| `tests/behat/behat_mod_videolearningtool.php:454` | `read_browser_playback_cycle` | Legge ultimo avvio reale, evento terminale richiesto e stato aggregato. |
| `tests/behat/behat_mod_videolearningtool.php:474` | `browser_playback_cycle_is_closed` | Verifica intervallo terminale positivo accettato dopo handshake della stessa sessione e credito chiuso. |
| `tests/behat/behat_mod_videolearningtool.php:491` | `the_videolearningtool_attention_policy_is` | Legge il JSON reale della pagina e confronta abilitazione e limiti effettivi senza modificarli. |
| `tests/behat/behat_mod_videolearningtool.php:513` | `i_use_half_speed_for_the_videolearningtool_attention_check` | Imposta 0,5x sulle fixture native/SDK invariate per attendere un minuto reale prima della fine del video. |
| `tests/behat/behat_mod_videolearningtool.php:539` | `the_videolearningtool_attention_check_pauses_playback` | Attende pausa reale e messaggio di attenzione vicino a 30 secondi video, senza accelerare timer o tracking. |
| `tests/behat/behat_mod_videolearningtool.php:562` | `the_videolearningtool_focus_policy_is` | Verifica la policy focus effettiva esposta dal JSON reale del player. |
| `tests/behat/behat_mod_videolearningtool.php:585` | `the_videolearningtool_html5_media_is_ready` | Waits for local HTML5 fixture metadata in Behat. |
| `tests/behat/behat_mod_videolearningtool.php:605` | `i_seek_the_videolearningtool_html5_media_to_seconds` | Drives a deterministic HTML5 seek in the browser test harness. |
| `tests/behat/behat_mod_videolearningtool.php:623` | `the_videolearningtool_html5_media_time_should_be_between` | Asserts the HTML5 media timestamp is inside the expected browser-test range. |
| `tests/behat/behat_mod_videolearningtool.php:649` | `the_videolearningtool_html5_media_playback_is` | Asserts deterministic HTML5 play/pause state in the Behat browser harness. |
| `tests/behat/behat_mod_videolearningtool.php:674` | `the_deterministic_videolearningtool_provider_is_ready` | Attende il doppio SDK deterministico del provider e l’adapter di produzione selezionati. |
| `tests/behat/behat_mod_videolearningtool.php:693` | `i_control_the_deterministic_videolearningtool_provider` | Aziona play/pausa attraverso la superficie SDK usata in produzione. |
| `tests/behat/behat_mod_videolearningtool.php:720` | `the_deterministic_videolearningtool_provider_playback_is` | Verifica lo stato play/pausa provider dopo un recovery asincrono dell’adapter di produzione. |
| `tests/behat/behat_mod_videolearningtool.php:741` | `i_seek_the_deterministic_videolearningtool_provider_to_seconds` | Aziona un seek deterministico al confine dell’adapter di produzione. |
| `tests/behat/behat_mod_videolearningtool.php:763` | `the_deterministic_videolearningtool_provider_time_is_between` | Richiede che il timestamp provider resti nell’intervallo atteso per una finestra di polling. |
| `tests/behat/behat_mod_videolearningtool.php:804` | `the_deterministic_videolearningtool_provider_time_matches_the_validated_frontier` | Verifica il rollback bloccato rispetto a una frontiera validata persistita dinamicamente stabile. |
| `tests/behat/behat_mod_videolearningtool.php:868` | `the_playback_credit_window_is_closed_by_an_accepted_pause` | Verifica che un ciclo play/pause browser reale usi una sessione vincolata dal server e chiuda la relativa finestra di credito. |
| `tests/behat/behat_mod_videolearningtool.php:937` | `no_validated_playback_exists` | Verifica che il caso browser inizi senza righe validate nel registro per attività/studente. |
| `tests/behat/behat_mod_videolearningtool.php:962` | `browser_playback_completes_moodle_tracking` | Attende stato reale, pausa browser accettata e completamento Moodle senza inserire progresso o completamento. |
| `tests/behat/behat_mod_videolearningtool.php:1031` | `allowed_forward_seek_preserves_unwatched_gap` | Legge registro/stato/completamento reali per richiedere visione prima e dopo il seek consentito senza credito sul gap. |
| `tests/behat/behat_mod_videolearningtool.php:1115` | `seek_intervals_exclude_unwatched_gap` | Verifica che intervalli persistiti positivi lascino scoperto il tratto centrale saltato della fixture browser di 60 secondi. |
| `tests/behat/behat_mod_videolearningtool.php:1137` | `i_pause_the_videolearningtool_player_after_rollback_recovery` | Osserva il recupero rollback nativo/SDK entro limiti definiti e mette in pausa dal media prima delle asserzioni sulla frontiera persistita. |
| `tests/behat/behat_mod_videolearningtool.php:1199` | `paused_player_matches_validated_frontier` | Attende che il media nativo/SDK double in pausa coincida stabilmente con la frontiera validata persistita. |
| `tests/behat/behat_mod_videolearningtool.php:1246` | `post_rollback_interactions_retain_safe_timestamps` | Legge azioni learner salvate e URL reale del composer Forum per verificare timestamp di frontiera, sessione e completamento conservato. |
| `tests/behat/behat_mod_videolearningtool.php:1340` | `the_user_has_watched_videolearningtool_through_seconds` | Seeds bounded validated watched evidence for deterministic post-seek Behat interaction scenarios. |
| `tests/behat/behat_mod_videolearningtool.php:1434` | `the_moodle_completion_state_for_videolearningtool_is` | Verifica lo stato completion core Moodle persistito dopo un’interazione browser Video Learning Tool. |
| `tests/behat/behat_mod_videolearningtool.php:1475` | `the_videolearningtool_forum_time_should_be_between` | Verifica che il composer Forum collegato mantenga un timestamp nell’intervallo validato atteso dopo il rollback. |
| `tests/behat/behat_mod_videolearningtool.php:1498` | `the_latest_seek_segment_matches_the_pre_seek_browser_time` | Verifica l’estremo pre-seek grezzo e rifiuta credito aggregato o resume all’interno del gap saltato. |
| `tests/behat/behat_mod_videolearningtool.php:1572` | `the_videolearningtool_completion_requirements_are_stacked_vertically` | Verifica layout a colonna calcolato e geometria verticale non sovrapposta per i requisiti Moodle raggruppati. |
| `tests/behat/behat_mod_videolearningtool.php:1625` | `i_submit_a_videolearningtool_reset_expecting` | Invia un POST reset autenticato reale; verifica rifiuto per permesso e conservazione oppure reset del solo target, poi ripristina una pagina normale senza disabilitare hook errori. |
| `tests/behat/behat_mod_videolearningtool.php:1761` | `videolearningtool_reset_snapshot` | Legge record plugin/voto/completion nativa del target e degli altri utenti per confronti reset senza normalizzare mutazioni. |
| `tests/behat/behat_mod_videolearningtool.php:1813` | `watched_progress_is_contiguous_and_retained` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/behat/behat_mod_videolearningtool.php:1843` | `i_watch_the_videolearningtool_player_through_seconds` | Attesa browser della visione reale, senza seek o crediti artificiali. |
| `tests/behat/behat_mod_videolearningtool.php:1872` | `i_submit_videolearningtool_settings_with_fixture_duration` | Usa metadati fissi di 60 secondi per la fixture YouTube riservata e clicca il vero pulsante Salva nello stesso task. |
| `tests/behat/behat_mod_videolearningtool.php:1902` | `the_videolearningtool_settings_match` | Compare saved settings after real Moodle duplication or a browser form submission. |
| `tests/cli_contract_test.php:35` | `test_validator_is_read_only_and_covers_release_contracts` | Funzione/metodo PHP nominato `test_validator_is_read_only_and_covers_release_contracts`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/cli_contract_test.php:65` | `test_course_analytics_benchmark_uses_real_read_only_metrics` | Funzione/metodo PHP nominato `test_course_analytics_benchmark_uses_real_read_only_metrics`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/cli_contract_test.php:87` | `test_cli_tools_are_documented_for_admins_and_maintainers` | Funzione/metodo PHP nominato `test_cli_tools_are_documented_for_admins_and_maintainers`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:39` | `test_required_reactions_activate_custom_completion` | Funzione/metodo PHP nominato `test_required_reactions_activate_custom_completion`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:59` | `test_required_reaction_or_semantics_match_tracker` | Funzione/metodo PHP nominato `test_required_reaction_or_semantics_match_tracker`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:80` | `test_all_reaction_types_check_uses_only_active_definitions` | Verifica il completamento con tipi di reazione attivi e cancellati logicamente. |
| `tests/completion_contract_test.php:115` | `test_disabled_acknowledgement_is_excluded_from_tracker_completion` | Funzione/metodo PHP nominato `test_disabled_acknowledgement_is_excluded_from_tracker_completion`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:140` | `test_disabled_reactions_are_excluded_from_tracker_completion` | Funzione/metodo PHP nominato `test_disabled_reactions_are_excluded_from_tracker_completion`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:160` | `test_moodle_completion_uses_composite_rule_contract` | Funzione/metodo PHP nominato `test_moodle_completion_uses_composite_rule_contract`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:176` | `test_form_includes_required_reactions_in_completion_contract` | Funzione/metodo PHP nominato `test_form_includes_required_reactions_in_completion_contract`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:211` | `test_instance_update_recalculates_changed_completion_configuration` | Funzione/metodo PHP nominato `test_instance_update_recalculates_changed_completion_configuration`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:238` | `test_acknowledgement_policy_changes_completion_signature_behaviorally` | Funzione/metodo PHP nominato `test_acknowledgement_policy_changes_completion_signature_behaviorally`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:273` | `test_empty_acknowledgement_is_not_a_custom_rule` | Funzione/metodo PHP nominato `test_empty_acknowledgement_is_not_a_custom_rule`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:292` | `test_completion_adapters_preserve_userid_without_state_row` | Funzione/metodo PHP nominato `test_completion_adapters_preserve_userid_without_state_row`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:305` | `test_custom_completion_sort_order_covers_standard_conditions` | Funzione/metodo PHP nominato `test_custom_completion_sort_order_covers_standard_conditions`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:317` | `test_reaction_or_logic_can_be_alternative_to_viewing_percentage` | Funzione/metodo PHP nominato `test_reaction_or_logic_can_be_alternative_to_viewing_percentage`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:353` | `test_activity_header_completion_badges_have_readable_contrast` | Funzione/metodo PHP nominato `test_activity_header_completion_badges_have_readable_contrast`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/completion_contract_test.php:368` | `test_activity_header_groups_composite_completion_description_safely` | Verifica il contratto esatto server-AMD per il raggruppamento, la gestione sicura del testo e la presenza della build generata. |
| `tests/completion_contract_test.php:402` | `test_active_condition_descriptions_preserve_composite_contract` | Verifica ordine pubblico, formattazione e composizione OR delle descrizioni di completamento percentuale e per reazioni. |
| `tests/course_analytics_test.php:41` | `test_course_rows_keep_activity_filter_and_empty_aggregates` | Verifica sul dashboard reale filtro per attività e forma degli aggregati vuoti. |
| `tests/course_analytics_test.php:63` | `test_median_handles_common_dataset_shapes` | Callable PHP `test_median_handles_common_dataset_shapes`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:72` | `test_state_summary_reuses_timeline_analytics` | Callable PHP `test_state_summary_reuses_timeline_analytics`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:96` | `test_state_summary_uses_last_valid_state_per_learner` | Callable PHP `test_state_summary_uses_last_valid_state_per_learner`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:115` | `test_state_summary_hides_drop_when_retention_denominator_is_suppressed` | Callable PHP `test_state_summary_hides_drop_when_retention_denominator_is_suppressed`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:133` | `test_state_summary_masks_small_activity_population` | Callable PHP `test_state_summary_masks_small_activity_population`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:154` | `test_state_summary_masks_small_completion_subgroups` | Callable PHP `test_state_summary_masks_small_completion_subgroups`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:175` | `test_largest_drop_ignores_suppressed_bins` | Callable PHP `test_largest_drop_ignores_suppressed_bins`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:190` | `test_period_summary_uses_only_segments_created_inside_period` | Callable PHP `test_period_summary_uses_only_segments_created_inside_period`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:249` | `test_period_summary_keeps_both_boundaries_and_ignores_invalid_rows` | Callable PHP `test_period_summary_keeps_both_boundaries_and_ignores_invalid_rows`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:313` | `test_period_loader_uses_segment_creation_time` | Callable PHP `test_period_loader_uses_segment_creation_time`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:325` | `test_participation_scope_is_independent_from_report_access` | Callable PHP `test_participation_scope_is_independent_from_report_access`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:361` | `test_course_analytics_reuses_canonical_learner_scope_sql` | Callable PHP `test_course_analytics_reuses_canonical_learner_scope_sql`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:373` | `test_exact_report_threshold_exposes_single_learner_state_summary` | Callable PHP `test_exact_report_threshold_exposes_single_learner_state_summary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:394` | `test_exact_report_threshold_exposes_single_learner_period_summary` | Callable PHP `test_exact_report_threshold_exposes_single_learner_period_summary`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/course_analytics_test.php:423` | `test_course_report_controller_uses_privacy_aware_counts` | Implementa `test_course_report_controller_uses_privacy_aware_counts` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/course_analytics_test.php:442` | `state` | Callable PHP `state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_event_writer_test.php:38` | `test_write_detailed_event_row` | Callable PHP `test_write_detailed_event_row`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_event_writer_test.php:81` | `test_write_overall_event_row` | Callable PHP `test_write_overall_event_row`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_event_writer_test.php:111` | `test_write_skips_unknown_positive_user` | Callable PHP `test_write_skips_unknown_positive_user`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_event_writer_test.php:138` | `test_write_overall_bookmark_count_without_timestamps` | Verifica le celle dei tempi vuote e il numero di studenti nel riepilogo dei segnalibri. |
| `tests/csv_export_test.php:37` | `test_delimiter_options_are_scope_specific` | Callable PHP `test_delimiter_options_are_scope_specific`; verifica gli insiemi espliciti di opzioni delimitatore di sito e attività. |
| `tests/csv_export_test.php:49` | `test_delimiter_resolution` | Callable PHP `test_delimiter_resolution`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:72` | `test_process_form_fields` | Callable PHP `test_process_form_fields`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:89` | `test_field_options_include_video_link` | Callable PHP `test_field_options_include_video_link`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:98` | `test_event_headers_match_custom_export_format` | Callable PHP `test_event_headers_match_custom_export_format`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:111` | `test_identity_columns_split_lastname_and_firstname` | Callable PHP `test_identity_columns_split_lastname_and_firstname`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:126` | `test_cluster_notes_concatenates_comments_and_counts_students` | Callable PHP `test_cluster_notes_concatenates_comments_and_counts_students`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:148` | `test_safe_value_blocks_formula_injection` | Callable PHP `test_safe_value_blocks_formula_injection`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:158` | `test_write_utf8_bom` | Callable PHP `test_write_utf8_bom`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_export_test.php:170` | `test_write_row_supports_section_sign_delimiter` | Callable PHP `test_write_row_supports_section_sign_delimiter`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/csv_field_access_test.php:36` | `setUp` | Isolate the permissions and load the custom-profile API. |
| `tests/csv_field_access_test.php:48` | `test_admin_exports_standard_and_custom_values_outside_identity_display_list` | An administrator can export populated fields outside the identity display list. |
| `tests/csv_field_access_test.php:81` | `test_scoped_viewer_gets_precise_reasons_and_only_visible_profile_fields` | A scoped viewer keeps hidden/custom restrictions even when the site preselects them. |
| `tests/csv_field_access_test.php:108` | `test_full_profile_permission_is_effective_only_in_its_course` | Full-profile permission grants the administrative scalar fields without changing global identity settings. |
| `tests/csv_field_access_test.php:142` | `test_unavailable_stored_preferences_survive_but_do_not_authorise_export` | Disabled selections survive an unrelated save while runtime CSV still omits their values. |
| `tests/csv_field_access_test.php:163` | `test_forged_unavailable_checkbox_does_not_add_a_new_preference` | An attacker cannot add a newly selected unavailable field through a forged checkbox. |
| `tests/csv_field_access_test.php:176` | `test_scalar_preferences_inheritance_and_explicit_none_remain_distinct` | Stored records, explicit none and inherited selections retain their distinct meaning. |
| `tests/csv_field_access_test.php:202` | `viewer` | Create a viewer with explicit field permissions, independent of archetype defaults. |
| `tests/focus_policy_test.php:37` | `test_exception_group_is_idempotent_hidden_and_non_participating` | Verifica la creazione stabile del gruppo nascosto e non partecipante. |
| `tests/focus_policy_test.php:58` | `test_member_receives_hidden_only_policy_when_site_is_strict` | Verifica l’eccezione al focus rigido per un membro autorizzato. |
| `tests/focus_policy_test.php:83` | `test_non_member_keeps_strict_policy` | Verifica che la policy strict resti effettiva fuori dal gruppo. |
| `tests/focus_policy_test.php:104` | `test_hidden_only_site_policy_is_unchanged` | Verifica che l’eccezione non indebolisca la normale policy hidden-only. |
| `tests/focus_policy_test.php:129` | `test_activity_lifecycle_and_view_are_wired_to_focus_policy` | Verifica i contratti di integrazione add, update, restore e view. |
| `tests/form_definition_test.php:36` | `setUp` | Carica Moodle QuickForm e le API condivise Forum e controlli HTML5. |
| `tests/form_definition_test.php:48` | `test_duration_fields_keep_defaults_decimal_values_and_status_descriptions` | Verifica durata zero/decimale manuale, input modificabile e descrizioni di stato live accessibili. |
| `tests/form_definition_test.php:87` | `test_duration_dom_config_matches_the_supplied_page_amd_init` | Verifica JSON DOM decodificato, contratti messaggi/campi e init AMD corrispondente solo sulla pagina fornita. |
| `tests/form_definition_test.php:154` | `test_caption_defaults_and_provider_dependencies_are_preserved` | Verifica default sottotitoli assenti/vuoti/zero/configurati e dipendenze/visibilità esatte per provider. |
| `tests/form_definition_test.php:205` | `test_caption_file_options_keep_webvtt_limits_for_a_normal_user` | Verifica tipi WebVTT reali QuickForm, numero trascrizioni, file interni dei picker e limiti effettivi per un utente ordinario. |
| `tests/form_definition_test.php:242` | `test_caption_override_permissions_are_course_scoped` | Verifica che i permessi reali per corso congelino solo sottotitoli/lingua mantenendo indipendenti gli strumenti temporizzati. |
| `tests/form_definition_test.php:283` | `test_player_behavior_keeps_defaults_inheritance_and_editable_values` | Verifica default sito misti, ereditarietà con zero, valori salvati modificabili, descrizione larghezza e download per upload. |
| `tests/form_definition_test.php:326` | `test_player_behavior_defaults_preserve_missing_empty_and_zero` | Verifica default booleani disabilitati per valori sito assenti, vuoti e zero espliciti. |
| `tests/form_definition_test.php:353` | `test_player_behavior_respects_course_override_permissions` | Verifica i sette campi e la descrizione larghezza con permessi reali tra corsi diversi. |
| `tests/form_definition_test.php:398` | `test_playback_choices_keep_site_scope_order_and_flat_values` | Verifica filtro sito, ordine canonico, valori checkbox piatti e visibilità per upload. |
| `tests/form_definition_test.php:439` | `test_playback_choices_respect_course_override_permissions` | Verifica permessi di override reali per corso e gruppi/figli congelati nel corso non autorizzato. |
| `tests/form_definition_test.php:473` | `test_playback_choices_keep_site_fallback_and_empty_groups` | Verifica default sito e omissione dei gruppi controlli e velocità senza scelte supportate. |
| `tests/form_definition_test.php:512` | `test_empty_course_disables_posting_and_freezes_destination` | Verifica la disabilitazione in un corso vuoto e il blocco della destinazione. |
| `tests/form_definition_test.php:530` | `test_choices_keep_course_scope_and_module_status` | Verifica filtri per corso, tipo e cancellazione, ordine e stato nascosto. |
| `tests/form_definition_test.php:571` | `test_unavailable_saved_forum_remains_an_editable_placeholder` | Verifica il segnaposto salvato non disponibile senza esporre l’etichetta di un altro corso. |
| `tests/form_definition_test.php:597` | `test_acknowledgement_fields_keep_context_and_safe_editor_options` | Verifica tempi della presa visione, contesto originale e opzioni di sicurezza dell’editor. |
| `tests/form_definition_test.php:634` | `test_csv_fields_keep_delimiters_names_and_order` | Verifica ereditarietà del delimitatore, opzioni e nomi/ordine stabili dei checkbox. |
| `tests/form_definition_test.php:666` | `test_csv_identity_fields_respect_context_and_hidden_field_permissions` | Verifica accesso alle identità per contesto e disabilitazione di campi nascosti o non configurati. |
| `tests/form_definition_test.php:710` | `test_integrity_fields_keep_disabled_defaults_and_accessible_policy` | Verifica i default integrità disabilitati e il riepilogo della policy accessibile predefinita. |
| `tests/form_definition_test.php:737` | `test_integrity_summary_uses_effective_site_settings` | Verifica etichette strict/fallback e limiti/intervallo di tolleranza normalizzati nella policy mostrata. |
| `tests/form_definition_test.php:765` | `test_random_pause_overrides_keep_optional_defaults_and_reused_labels` | Verifica il form reale: default zero, etichette riusate, descrizioni accessibili e valori personalizzati. |
| `tests/form_duration_validation_test.php:35` | `test_detected_upper_bound_applies_to_all_sources` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `tests/form_duration_validation_test.php:54` | `test_reaction_and_bookmark_edits_do_not_skip_duration_validation` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `tests/form_duration_validation_test.php:66` | `test_stale_metadata_is_ignored_after_source_or_link_changes` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `tests/form_duration_validation_test.php:86` | `test_unavailable_metadata_preserves_manual_duration` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `tests/form_duration_validation_test.php:103` | `test_decimal_precision_and_existing_required_duration_rules` | Controllo durata legato alla sorgente, coordinamento salvataggio o relativa regressione. |
| `tests/form_playback_settings_test.php:35` | `setUp` | Carica l'implementazione reale Moodle QuickForm. |
| `tests/form_playback_settings_test.php:45` | `test_site_defaults_preserve_missing_empty_zero_and_one` | Verifica fallback assente/vuoto e default sito zero/uno espliciti su checkbox reali. |
| `tests/form_playback_settings_test.php:88` | `test_course_override_lock_preserves_defaults_and_unlocked_fields` | Verifica permessi reali per corso, avviso, esattamente sette campi congelati e controlli originali modificabili. |
| `tests/form_playback_settings_test.php:146` | `test_rate_choices_and_saved_values_are_preserved` | Verifica opzioni di velocità, selezioni salvate in centesimi e valore resume. |
| `tests/form_preprocessing_test.php:36` | `setUp` | Load the shared form field names and stored playback defaults explicitly. |
| `tests/form_preprocessing_test.php:44` | `test_completion_defaults_preserve_edit_values` | Callable PHP `test_completion_defaults_preserve_edit_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/form_preprocessing_test.php:69` | `test_reaction_notice_defaults_preserve_editors_and_presets` | Callable PHP `test_reaction_notice_defaults_preserve_editors_and_presets`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/form_preprocessing_test.php:93` | `test_playback_defaults_preserve_selected_controls` | Callable PHP `test_playback_defaults_preserve_selected_controls`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/form_preprocessing_test.php:108` | `test_csv_defaults_respect_explicit_and_empty_field_sets` | Callable PHP `test_csv_defaults_respect_explicit_and_empty_field_sets`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/form_reaction_settings_test.php:35` | `setUp` | Carica QuickForm reale e API condivise dei preset. |
| `tests/form_reaction_settings_test.php:46` | `test_defaults_dependencies_and_notice_editor_context_are_preserved` | Verifica default generali, dipendenze esatte e opzioni sicure dell'editor nei contesti corso/modulo. |
| `tests/form_reaction_settings_test.php:101` | `test_preset_selector_keeps_configuration_guard_and_saved_values` | Verifica guardia senza preset, scelte con nome, default cluster e valori salvati del selettore/JSON. |
| `tests/form_reaction_settings_test.php:139` | `test_completion_lock_respects_course_permission_and_row_count` | Verifica permessi di completamento distinti dal player, con zero righe e blocchi limitati al conteggio effettivo. |
| `tests/form_reaction_settings_test.php:193` | `test_row_fields_preserve_order_types_picker_targets_and_file_options` | Verifica ordine di righe non consecutive, tipi di pulizia, target univoci e opzioni immagini interne originali. |
| `tests/form_reaction_settings_test.php:276` | `test_row_visibility_is_isolated_and_saved_icon_values_are_preserved` | Verifica dipendenze esatte per riga e valori salvati vuoti/emoji/Font Awesome/file senza interferenze fra righe. |
| `tests/form_reaction_settings_test.php:326` | `test_activity_form_retains_repeat_count_add_button_and_upload_options` | Esegue il ciclo righe del form reale per verificare conteggi minimo/limitato, pulsante Aggiungi senza invio e opzioni immagini. |
| `tests/form_validation_test.php:36` | `test_scalar_settings_errors_preserve_existing_rules` | Funzione/metodo PHP nominato `test_scalar_settings_errors_preserve_existing_rules`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/form_validation_test.php:72` | `test_acknowledgement_errors_preserve_existing_rules` | Funzione/metodo PHP nominato `test_acknowledgement_errors_preserve_existing_rules`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/form_validation_test.php:91` | `test_completion_rule_enabled_preserves_existing_rules` | Funzione/metodo PHP nominato `test_completion_rule_enabled_preserves_existing_rules`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/form_validation_test.php:138` | `test_duration_errors_preserve_existing_rules` | Funzione/metodo PHP nominato `test_duration_errors_preserve_existing_rules`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/form_validation_test.php:156` | `test_mod_form_delegates_autonomous_validation_policy` | Funzione/metodo PHP nominato `test_mod_form_delegates_autonomous_validation_policy`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:37` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/forum_bridge_test.php:45` | `test_disabled_integration_is_rejected` | Callable PHP `test_disabled_integration_is_rejected`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/forum_bridge_test.php:59` | `test_enrolled_student_can_resolve_compatible_forum` | Callable PHP `test_enrolled_student_can_resolve_compatible_forum`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/forum_bridge_test.php:86` | `test_learner_forum_timestamp_requires_watched_progress` | Funzione/metodo PHP nominato `test_learner_forum_timestamp_requires_watched_progress`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:105` | `test_learner_forum_timestamp_accepts_watched_progress` | Funzione/metodo PHP nominato `test_learner_forum_timestamp_accepts_watched_progress`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:132` | `test_learner_forum_timestamp_accepts_allowed_forward_seek_session` | Funzione/metodo PHP nominato `test_learner_forum_timestamp_accepts_allowed_forward_seek_session`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:177` | `test_teacher_forum_timestamp_bypasses_learner_watched_check` | Funzione/metodo PHP nominato `test_teacher_forum_timestamp_bypasses_learner_watched_check`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:196` | `test_dual_role_learner_does_not_bypass_watched_check` | Funzione/metodo PHP nominato `test_dual_role_learner_does_not_bypass_watched_check`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:219` | `test_forum_composer_invokes_timestamp_access_validation` | Funzione/metodo PHP nominato `test_forum_composer_invokes_timestamp_access_validation`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/forum_bridge_test.php:236` | `insert_validated_segment` | Funzione/metodo PHP nominato `insert_validated_segment`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/generator/lib.php:43` | `create_instance` | Creates deterministic Video Learning Tool module fixtures for PHPUnit and Behat. |
| `tests/generator_test.php:35` | `test_generator_creates_activity_with_learner_features` | Verifies the generator can create an activity with learner study tools enabled. |
| `tests/generator_test.php:67` | `test_generator_creates_local_html5_fixture` | Verifies the generator stores the deterministic HTML5 fixture in the module filearea. |
| `tests/generator_test.php:98` | `test_generator_creates_youtube_provider_fixture` | Verifica identificatore riservato e durata del fixture YouTube deterministico. |
| `tests/generator_test.php:118` | `test_generator_creates_vimeo_provider_fixture` | Verifica identificatore riservato e durata del fixture Vimeo deterministico. |
| `tests/generator_test.php:138` | `test_generator_links_named_forum_fixture` | Verifica che il generator risolva per nome un Forum dello stesso corso per fixture browser deterministiche. |
| `tests/gradebook_restore_contract_test.php:35` | `test_restore_step_does_not_create_grade_item_before_core_grade_restore` | Funzione/metodo PHP nominato `test_restore_step_does_not_create_grade_item_before_core_grade_restore`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/gradebook_restore_contract_test.php:49` | `test_gradebook_repair_keeps_one_item_and_moves_user_grades` | Funzione/metodo PHP nominato `test_gradebook_repair_keeps_one_item_and_moves_user_grades`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/gradebook_restore_contract_test.php:113` | `test_gradebook_repair_removes_missing_course_module_context` | Verifica la rimozione upgrade-safe di un grade item la cui attività non ha più un contesto course module. |
| `tests/gradebook_restore_contract_test.php:162` | `test_uninstall_hook_cleans_valid_and_orphan_grade_items_first` | Verifica Grade API per contesti validi e fallback DML per orfani esistenti prima della rimozione modulo core. |
| `tests/gradebook_restore_contract_test.php:232` | `test_uninstall_hook_scopes_completion_with_and_without_grades` | Verifica pulizia completion nell’hook uninstall su due corsi con voti, senza voti e in ripetizione, conservando il Forum vicino. |
| `tests/integrity_test.php:36` | `test_event_type_validation_is_allowlist_based` | Callable PHP `test_event_type_validation_is_allowlist_based`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/integrity_test.php:48` | `test_summary_applies_distinct_user_privacy_threshold` | Callable PHP `test_summary_applies_distinct_user_privacy_threshold`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/integrity_test.php:73` | `test_random_pause_bounds_are_configurable_and_normalised` | Callable PHP `test_random_pause_bounds_are_configurable_and_normalised`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/integrity_test.php:91` | `test_focus_policy_defaults_and_strict_override` | Callable PHP `test_focus_policy_defaults_and_strict_override`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/learner_scope_test.php:36` | `test_can_participate_is_independent_from_report_access` | Funzione/metodo PHP nominato `test_can_participate_is_independent_from_report_access`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/learner_scope_test.php:63` | `test_participation_entrypoints_reuse_canonical_helper` | Funzione/metodo PHP nominato `test_participation_entrypoints_reuse_canonical_helper`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/lib_test.php:55` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:63` | `test_supports_expected_core_features` | Callable PHP `test_supports_expected_core_features`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:75` | `test_groups_are_explicitly_not_supported` | Callable PHP `test_groups_are_explicitly_not_supported`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:83` | `test_activity_chooser_metadata_is_reported` | Callable PHP `test_activity_chooser_metadata_is_reported`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:91` | `test_unknown_feature_returns_null` | Callable PHP `test_unknown_feature_returns_null`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:98` | `test_reaction_icon_class_validation_preserves_allowlist` | Verifica i decoratori Font Awesome ammessi e il rifiuto fail-closed di liste classi malformate, ambigue o sovradimensionate. |
| `tests/lib_test.php:127` | `test_reaction_definition_record_keeps_icon_and_completion_boundaries` | Verifica il fallback per icone non valide, le icone caricate e l’ordine delle reazioni. |
| `tests/lib_test.php:153` | `test_reaction_icon_file_operations_preserve_missing_draft_and_clear_on_switch` | Verifica conservazione delle icone senza bozza e cancellazione dopo il cambio a emoji. |
| `tests/lib_test.php:181` | `test_file_serving_respects_activity_source_and_timed_text_settings` | Verifica sorgente e impostazioni del testo temporizzato per i file caricati. |
| `tests/lib_test.php:212` | `test_file_serving_checks_stored_file_content_before_delivery` | Verifica estensioni rifiutate, MIME delle immagini e WebVTT non valido. |
| `tests/lib_test.php:245` | `test_video_field_processing_rejects_unknown_form_objects` | Verifica che la normalizzazione dei campi video rifiuti collaboratori non nulli diversi da un Moodle form. |
| `tests/lib_test.php:253` | `test_uploaded_files_resolve_context_without_coursemodule_form_field` | Verifica il fallback del contesto modulo basato sull'istanza quando i dati di video e poster omettono `coursemodule`. |
| `tests/lib_test.php:298` | `test_upload_url_rejects_course_module_instance_mismatch` | Verifica che la risoluzione URL rifiuti un id modulo corso appartenente a un'altra istanza attività. |
| `tests/lib_test.php:316` | `test_player_behavior_fields_normalise_bookmark_setting` | Callable PHP `test_player_behavior_fields_normalise_bookmark_setting`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:342` | `test_caption_normalisation_preserves_provider_timed_text_settings` | Callable PHP `test_caption_normalisation_preserves_provider_timed_text_settings`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/lib_test.php:361` | `test_whitelist_record_discards_non_table_fields` | Verifica che il filtro dei record attività conservi le colonne reali e scarti i valori riservati al form. |
| `tests/lifecycle_integration_test.php:37` | `test_removed_personal_items_do_not_survive_user_backup` | Implementa `test_removed_personal_items_do_not_survive_user_backup` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/lifecycle_integration_test.php:67` | `test_legacy_backup_removed_personal_items_are_not_restored` | Implementa `test_legacy_backup_removed_personal_items_are_not_restored` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/lifecycle_integration_test.php:83` | `test_restore_without_users_keeps_configuration_and_shared_files` | Esegue un ripristino reale senza utenti e verifica configurazione, file, assenza di dati studente e isolamento origine. |
| `tests/lifecycle_integration_test.php:109` | `test_restore_with_users_rebuilds_evidence_and_scopes_privacy_erasure` | Esegue un ripristino con utenti e retention destinazione, poi verifica stato ricostruito, export e cancellazione circoscritta. |
| `tests/lifecycle_integration_test.php:181` | `test_standard_course_reset_honours_selection_and_preserves_other_courses` | Invoca il reset Moodle reale con opzione disattivata/attivata su due attività, verificando dati, voti, completion e altro corso. |
| `tests/lifecycle_integration_test.php:259` | `test_activity_deletion_removes_owned_records_without_touching_its_neighbour` | Esegue la cancellazione sincrona Moodle reale e controlla righe/file/voti/contesto propri, conservando l’attività vicina. |
| `tests/lifecycle_integration_test.php:310` | `test_registered_retention_task_cleans_restored_data_and_is_repeatable` | Esegue il task registrato dopo un restore reale: policy illimitata/finita, progresso validato, scadenza totale e ripetizione, conservando configurazione/file/voti condivisi. |
| `tests/lifecycle_integration_test.php:432` | `create_fixture` | Prepara fixture popolate in un corso nuovo o esistente, con configurazione/file condivisi e due studenti. |
| `tests/lifecycle_integration_test.php:516` | `insert_user_records` | Prepara input vecchi, conservati e non validati più stato/completion obsoleti per regressioni sul ciclo di vita. |
| `tests/lifecycle_integration_test.php:577` | `restore_course` | Esegue controller Moodle reali di backup/restore in un nuovo corso con policy esplicita per utenti e retention. |
| `tests/lifecycle_integration_test.php:627` | `append_removed_items_to_backup` | Implementa `append_removed_items_to_backup` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/lifecycle_integration_test.php:655` | `assert_restored_configuration` | Verifica configurazione ripristinata, mapping Forum/reazioni, unicità grade item e hash dei file condivisi. |
| `tests/lifecycle_integration_test.php:718` | `snapshot` | Legge i record studente plugin ordinati per confronti esatti di isolamento dell’origine. |
| `tests/locallib_test.php:62` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:70` | `test_extract_videoid_accepts_supported_youtube_urls` | Callable PHP `test_extract_videoid_accepts_supported_youtube_urls`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:87` | `test_extract_vimeo_id_accepts_supported_vimeo_urls` | Callable PHP `test_extract_vimeo_id_accepts_supported_vimeo_urls`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:102` | `test_format_seconds_clamps_and_formats_duration` | Callable PHP `test_format_seconds_clamps_and_formats_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:112` | `test_format_video_timestamp_uses_total_duration` | Callable PHP `test_format_video_timestamp_uses_total_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:121` | `test_parse_video_timestamp_accepts_supported_formats` | Callable PHP `test_parse_video_timestamp_accepts_supported_formats`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:138` | `test_parse_report_timestamp_requires_colon_format` | Callable PHP `test_parse_report_timestamp_requires_colon_format`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:149` | `test_get_config_int_preserves_zero_and_clamps_values` | Callable PHP `test_get_config_int_preserves_zero_and_clamps_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:165` | `test_get_config_int_rejects_invalid_bounds` | Callable PHP `test_get_config_int_rejects_invalid_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:173` | `test_get_playback_speeds_filters_and_applies_site_cap` | Callable PHP `test_get_playback_speeds_filters_and_applies_site_cap`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:192` | `test_playback_speed_helper_stages_are_deterministic` | Callable PHP `test_playback_speed_helper_stages_are_deterministic`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:210` | `test_tracking_playback_speeds_include_blocked_seek_penalty_only_when_needed` | Funzione/metodo PHP nominato `test_tracking_playback_speeds_include_blocked_seek_penalty_only_when_needed`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/locallib_test.php:235` | `test_parse_moodle_reaction_emoji_source_filters_and_groups_values` | Callable PHP `test_parse_moodle_reaction_emoji_source_filters_and_groups_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:252` | `test_reaction_icon_picker_fragments_build_accessible_markup` | Callable PHP `test_reaction_icon_picker_fragments_build_accessible_markup`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:273` | `test_compatible_forum_types_exclude_single_use_forums` | Callable PHP `test_compatible_forum_types_exclude_single_use_forums`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:280` | `test_build_replay_url_applies_window_and_duration` | Callable PHP `test_build_replay_url_applies_window_and_duration`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:294` | `test_build_forum_subject_replaces_supported_placeholders` | Callable PHP `test_build_forum_subject_replaces_supported_placeholders`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:308` | `test_build_forum_subject_uses_default_template` | Callable PHP `test_build_forum_subject_uses_default_template`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/locallib_test.php:319` | `test_render_reaction_icon_includes_visible_label` | Verifica che le icone di reazione includano sempre l'etichetta accessibile visibile. |
| `tests/locallib_test.php:336` | `test_reaction_collections_use_explicit_deletion_scopes` | Verifica le collezioni distinte per reazioni attive e lifecycle completo. |
| `tests/microsoft_activity_probe_test.php:45` | `setUp` | Native activity-bound diagnostic regression or isolated fixture: setUp. |
| `tests/microsoft_activity_probe_test.php:57` | `test_context_reads_saved_identity_without_writing_data` | Native activity-bound diagnostic regression or isolated fixture: test context reads saved identity without writing data. |
| `tests/microsoft_activity_probe_test.php:72` | `test_teacher_is_denied_before_module_lookup` | Native activity-bound diagnostic regression or isolated fixture: test teacher is denied before module lookup. |
| `tests/microsoft_activity_probe_test.php:84` | `test_guest_is_denied_before_module_lookup` | Native activity-bound diagnostic regression or isolated fixture: test guest is denied before module lookup. |
| `tests/microsoft_activity_probe_test.php:93` | `test_site_configuration_permission_does_not_bypass_course_permission` | Native activity-bound diagnostic regression or isolated fixture: test site configuration permission does not bypass course permission. |
| `tests/microsoft_activity_probe_test.php:112` | `test_nonpositive_module_ids_are_rejected` | Native activity-bound diagnostic regression or isolated fixture: test nonpositive module ids are rejected. |
| `tests/microsoft_activity_probe_test.php:126` | `test_other_module_type_is_rejected` | Native activity-bound diagnostic regression or isolated fixture: test other module type is rejected. |
| `tests/microsoft_activity_probe_test.php:136` | `test_bound_form_has_no_editable_identity_or_account` | Native activity-bound diagnostic regression or isolated fixture: test bound form has no editable identity or account. |
| `tests/microsoft_activity_probe_test.php:153` | `test_get_does_not_submit_a_bound_probe` | Native activity-bound diagnostic regression or isolated fixture: test get does not submit a bound probe. |
| `tests/microsoft_activity_probe_test.php:163` | `test_bound_form_rejects_invalid_sesskey` | Native activity-bound diagnostic regression or isolated fixture: test bound form rejects invalid sesskey. |
| `tests/microsoft_activity_probe_test.php:175` | `test_invalid_or_stale_saved_references_are_rejected` | Native activity-bound diagnostic regression or isolated fixture: test invalid or stale saved references are rejected. |
| `tests/microsoft_activity_probe_test.php:187` | `test_valid_post_ignores_forged_target_and_system_account` | Native activity-bound diagnostic regression or isolated fixture: test valid post ignores forged target and system account. |
| `tests/microsoft_activity_probe_test.php:209` | `test_new_request_uses_the_latest_saved_reference` | Native activity-bound diagnostic regression or isolated fixture: test new request uses the latest saved reference. |
| `tests/microsoft_activity_probe_test.php:232` | `test_bound_operation_is_allowlisted` | Native activity-bound diagnostic regression or isolated fixture: test bound operation is allowlisted. |
| `tests/microsoft_activity_probe_test.php:248` | `test_shortcut_is_admin_only_and_contains_no_resource_identity` | Native activity-bound diagnostic regression or isolated fixture: test shortcut is admin only and contains no resource identity. |
| `tests/microsoft_activity_probe_test.php:272` | `test_saved_identity_reuses_personal_transport_and_preserves_data` | Native activity-bound diagnostic regression or isolated fixture: test saved identity reuses personal transport and preserves data. |
| `tests/microsoft_activity_probe_test.php:319` | `activity` | Native activity-bound diagnostic regression or isolated fixture: activity. |
| `tests/microsoft_activity_probe_test.php:330` | `service` | Native activity-bound diagnostic regression or isolated fixture: service. |
| `tests/microsoft_activity_probe_test.php:354` | `reference` | Native activity-bound diagnostic regression or isolated fixture: reference. |
| `tests/microsoft_activity_probe_test.php:366` | `snapshot` | Native activity-bound diagnostic regression or isolated fixture: snapshot. |
| `tests/microsoft_activity_reference_test.php:39` | `setUp` | Keep all identities and service settings isolated without a tenant connection. |
| `tests/microsoft_activity_reference_test.php:48` | `test_diagnostic_reference_is_canonicalised` | The existing diagnostic output is accepted without copying transient URLs. |
| `tests/microsoft_activity_reference_test.php:60` | `test_malformed_or_private_payloads_are_rejected` | Scalar grammar rejects credentials, malformed shapes and ambiguous versions. |
| `tests/microsoft_activity_reference_test.php:81` | `test_portable_identity_discards_the_local_binding` | A backup carries only portable resource identifiers, including after restore. |
| `tests/microsoft_activity_reference_test.php:96` | `test_portable_import_rejects_private_or_unknown_fields` | A portable backup cannot smuggle a site binding, credential or resource URL. |
| `tests/microsoft_activity_reference_test.php:112` | `test_new_reference_uses_the_selected_local_service` | New local metadata requires an enabled selected Microsoft service. |
| `tests/microsoft_activity_reference_test.php:124` | `test_unchanged_and_sparse_updates_survive_configuration_changes` | A service change never silently rewrites an existing activity identity. |
| `tests/microsoft_activity_reference_test.php:140` | `test_teacher_can_clear_a_stale_reference` | Authorised removal is possible even when the original service has gone away. |
| `tests/microsoft_activity_reference_test.php:152` | `test_changed_reference_requires_the_current_service` | A mismatched or absent local service is rejected before a changed identity is saved. |
| `tests/microsoft_activity_reference_test.php:167` | `test_disabled_and_non_microsoft_services_are_rejected` | Disabling or selecting a different provider cannot grant a binding. |
| `tests/microsoft_activity_reference_test.php:183` | `test_restored_reference_requires_deliberate_rebinding` | Restored resource ids remain unbound on ordinary edits even with a new service selected. |
| `tests/microsoft_activity_reference_test.php:198` | `test_deliberate_rebinding_overrides_only_the_local_service` | An explicit rebind uses the destination setting rather than an imported source id. |
| `tests/microsoft_activity_reference_test.php:210` | `test_empty_or_missing_reference_cannot_be_bound` | A binding action never invents a target when the reference field is absent or empty. |
| `tests/microsoft_activity_reference_test.php:222` | `test_unprivileged_user_cannot_change_or_clear_reference` | Reference edits and clears require course activity management permission. |
| `tests/microsoft_activity_reference_test.php:243` | `test_form_errors_do_not_expose_submitted_contents` | Field validation reports a translatable error without reflecting private input. |
| `tests/microsoft_activity_reference_test.php:252` | `test_activity_callbacks_preserve_active_video_and_learner_tables` | Actual activity callbacks persist metadata while retaining the playable source. |
| `tests/microsoft_activity_reference_test.php:286` | `test_invalid_update_does_not_partially_write_the_activity` | Invalid metadata aborts a real activity update before changing any stored activity field. |
| `tests/microsoft_activity_reference_test.php:303` | `service` | Create only local OAuth configuration; no token or HTTP client is requested. |
| `tests/microsoft_activity_reference_test.php:319` | `editing_teacher` | Use a genuine course role when checking permitted local metadata changes. |
| `tests/microsoft_activity_reference_test.php:331` | `reference` | Produce the fixed resource identity under a caller-selected local binding. |
| `tests/microsoft_activity_reference_test.php:343` | `assert_invalid` | Assert a bounded validation error without exposing the submitted marker. |
| `tests/microsoft_graph_test.php:46` | `setUp` | Funzione diagnostica provider `setUp`; il DocBlock definisce input, output ed effetti. |
| `tests/microsoft_graph_test.php:57` | `tearDown` | Funzione diagnostica provider `tearDown`; il DocBlock definisce input, output ed effetti. |
| `tests/microsoft_graph_test.php:66` | `test_explicit_resource_paths_and_selects` | Regressione nativa `test_explicit_resource_paths_and_selects`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:80` | `test_invalid_targets_never_obtain_an_oauth_client` | Regressione nativa `test_invalid_targets_never_obtain_an_oauth_client`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:96` | `test_unconfigured_probe_is_inert` | Regressione nativa `test_unconfigured_probe_is_inert`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:107` | `test_http_site_cannot_refresh_tokens` | Regressione nativa `test_http_site_cannot_refresh_tokens`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:119` | `test_incomplete_issuers_cannot_obtain_clients` | Regressione nativa `test_incomplete_issuers_cannot_obtain_clients`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:131` | `test_untrusted_oauth_destinations_are_refused_before_factory` | Simula endpoint memorizzati corrotti e verifica sette rifiuti locali/endpoint senza OAuth o Graph. |
| `tests/microsoft_graph_test.php:158` | `test_untrusted_authorization_endpoint_is_refused` | Regressione nativa `test_untrusted_authorization_endpoint_is_refused`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:168` | `test_oauth_unavailable_is_not_graph_success` | Regressione nativa `test_oauth_unavailable_is_not_graph_success`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:183` | `test_oauth_exception_is_redacted` | Regressione nativa `test_oauth_exception_is_redacted`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:198` | `test_ready_probe_uses_core_client_without_activity_writes` | Regressione nativa `test_ready_probe_uses_core_client_without_activity_writes`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:234` | `test_drive_metadata_is_allowlisted` | Regressione nativa `test_drive_metadata_is_allowlisted`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:251` | `test_video_metadata_conversion_and_redaction` | Regressione nativa `test_video_metadata_conversion_and_redaction`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:273` | `test_request_transport_policy` | Regressione nativa `test_request_transport_policy`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:296` | `test_http_failures_do_not_parse_or_echo_provider_errors` | Regressione nativa `test_http_failures_do_not_parse_or_echo_provider_errors`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:315` | `test_transport_errors_override_http_success` | Regressione nativa `test_transport_errors_override_http_success`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:325` | `test_transport_exception_is_redacted` | Regressione nativa `test_transport_exception_is_redacted`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:336` | `test_invalid_responses_are_rejected` | Regressione nativa `test_invalid_responses_are_rejected`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:352` | `test_non_video_and_deleted_items_are_rejected` | Regressione nativa `test_non_video_and_deleted_items_are_rejected`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:369` | `test_invalid_video_numbers_are_rejected` | Regressione nativa `test_invalid_video_numbers_are_rejected`; il DocBlock definisce il confine verificato. |
| `tests/microsoft_graph_test.php:387` | `inert_probe` | Funzione diagnostica provider `inert_probe`; il DocBlock definisce input, output ed effetti. |
| `tests/microsoft_graph_test.php:401` | `response_client` | Funzione diagnostica provider `response_client`; il DocBlock definisce input, output ed effetti. |
| `tests/microsoft_graph_test.php:416` | `create_issuer` | Funzione diagnostica provider `create_issuer`; il DocBlock definisce input, output ed effetti. |
| `tests/microsoft_preview_test.php:52` | `setUp` | Funzione PHP `setUp` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:65` | `tearDown` | Funzione PHP `tearDown` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:75` | `test_preview_urls_are_preserved_only_in_the_private_accessor` | Funzione PHP `test_preview_urls_are_preserved_only_in_the_private_accessor` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:94` | `test_unsafe_preview_destinations_are_rejected` | Funzione PHP `test_unsafe_preview_destinations_are_rejected` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:117` | `test_only_supported_embed_paths_are_accepted` | Funzione PHP `test_only_supported_embed_paths_are_accepted` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:132` | `test_preview_does_not_relax_the_existing_page_link_boundary` | Funzione PHP `test_preview_does_not_relax_the_existing_page_link_boundary` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:141` | `test_unverified_preview_authentication_does_not_create_a_frame_url` | Contratto anteprima privata `test_unverified_preview_authentication_does_not_create_a_frame_url`; vedere documentazione sorgente e test nativi. |
| `tests/microsoft_preview_test.php:163` | `test_preview_serialisation_is_allowlisted` | Funzione PHP `test_preview_serialisation_is_allowlisted` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:181` | `test_graph_preview_uses_the_same_ids_and_bounded_json_post` | Funzione PHP `test_graph_preview_uses_the_same_ids_and_bounded_json_post` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:195` | `test_graph_preview_requires_a_video_item` | Funzione PHP `test_graph_preview_requires_a_video_item` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:204` | `test_graph_preview_rejects_invalid_ids_before_http` | Funzione PHP `test_graph_preview_rejects_invalid_ids_before_http` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:213` | `test_unsuccessful_metadata_never_posts_a_preview` | Funzione PHP `test_unsuccessful_metadata_never_posts_a_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:226` | `test_non_video_metadata_never_posts_a_preview` | Funzione PHP `test_non_video_metadata_never_posts_a_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:242` | `test_invalid_metadata_body_never_posts_a_preview` | Funzione PHP `test_invalid_metadata_body_never_posts_a_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:253` | `test_preview_http_failures_are_redacted_and_not_retried` | Funzione PHP `test_preview_http_failures_are_redacted_and_not_retried` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:273` | `test_preview_transport_failures_are_reduced` | Funzione PHP `test_preview_transport_failures_are_reduced` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:290` | `test_invalid_preview_responses_are_rejected` | Funzione PHP `test_invalid_preview_responses_are_rejected` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:306` | `test_post_only_preview_is_reported_unavailable` | Funzione PHP `test_post_only_preview_is_reported_unavailable` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:317` | `test_graph_cannot_return_an_arbitrary_frame_source` | Funzione PHP `test_graph_cannot_return_an_arbitrary_frame_source` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:327` | `test_teacher_cannot_request_a_preview` | Funzione PHP `test_teacher_cannot_request_a_preview` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:339` | `test_guest_cannot_request_preview_readiness` | Funzione PHP `test_guest_cannot_request_preview_readiness` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:348` | `test_personal_invalid_target_stops_before_oauth` | Funzione PHP `test_personal_invalid_target_stops_before_oauth` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:363` | `test_personal_preview_requires_local_configuration` | Funzione PHP `test_personal_preview_requires_local_configuration` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:378` | `test_personal_preview_checks_identity_endpoints` | Funzione PHP `test_personal_preview_checks_identity_endpoints` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:398` | `test_disconnected_personal_account_has_no_preview_or_fallback` | Funzione PHP `test_disconnected_personal_account_has_no_preview_or_fallback` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:417` | `test_personal_preview_preserves_activity_data_and_identity` | Funzione PHP `test_personal_preview_preserves_activity_data_and_identity` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:442` | `test_personal_preview_redacts_oauth_exceptions` | Funzione PHP `test_personal_preview_redacts_oauth_exceptions` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:456` | `test_preview_form_has_explicit_personal_video_requirements` | Funzione PHP `test_preview_form_has_explicit_personal_video_requirements` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:472` | `test_preview_cannot_be_submitted_by_get` | Funzione PHP `test_preview_cannot_be_submitted_by_get` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:485` | `test_preview_form_rejects_invalid_sesskey` | Funzione PHP `test_preview_form_rejects_invalid_sesskey` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:500` | `test_controller_preview_boundary_and_frame_attributes` | Funzione PHP `test_controller_preview_boundary_and_frame_attributes` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:519` | `test_privacy_metadata_declares_microsoft_transfers` | Verifica la dichiarazione Privacy API dei trasferimenti Microsoft e le relative chiavi lingua. |
| `tests/microsoft_preview_test.php:538` | `create_issuer` | Funzione PHP `create_issuer` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:561` | `video_body` | Funzione PHP `video_body` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:573` | `idle_client` | Funzione PHP `idle_client` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:588` | `metadata_client` | Funzione PHP `metadata_client` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:610` | `preview_client` | Funzione PHP `preview_client` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_preview_test.php:641` | `transport_options` | Funzione PHP `transport_options` per anteprima Microsoft privata; vedere DocBlock e contratto delle regressioni native. |
| `tests/microsoft_probe_form_test.php:37` | `setUp` | Regressione nativa della verifica Microsoft: setUp. |
| `tests/microsoft_probe_form_test.php:46` | `test_valid_identifiers_and_optional_item` | Regressione nativa della verifica Microsoft: test_valid_identifiers_and_optional_item. |
| `tests/microsoft_probe_form_test.php:58` | `test_invalid_drive_ids_are_not_repaired` | Regressione nativa della verifica Microsoft: test_invalid_drive_ids_are_not_repaired. |
| `tests/microsoft_probe_form_test.php:68` | `test_invalid_item_has_a_field_error` | Regressione nativa della verifica Microsoft: test_invalid_item_has_a_field_error. |
| `tests/microsoft_probe_form_test.php:79` | `test_get_cannot_submit_a_probe` | Regressione nativa della verifica Microsoft: test_get_cannot_submit_a_probe. |
| `tests/microsoft_probe_form_test.php:89` | `test_invalid_sesskey_is_rejected` | Regressione nativa della verifica Microsoft: test_invalid_sesskey_is_rejected. |
| `tests/microsoft_probe_form_test.php:101` | `test_valid_post_preserves_target` | Regressione nativa della verifica Microsoft: test_valid_post_preserves_target. |
| `tests/microsoft_probe_form_test.php:113` | `test_invalid_post_returns_no_probe_data` | Regressione nativa della verifica Microsoft: test_invalid_post_returns_no_probe_data. |
| `tests/microsoft_probe_form_test.php:122` | `test_admin_node_requires_site_configuration` | Regressione nativa della verifica Microsoft: test_admin_node_requires_site_configuration. |
| `tests/microsoft_probe_form_test.php:141` | `test_controller_checks_precede_probe` | Regressione nativa della verifica Microsoft: test_controller_checks_precede_probe. |
| `tests/microsoft_reference_restore_test.php:35` | `setUp` | Isolate the course controllers and their local fixtures from real providers. |
| `tests/microsoft_reference_restore_test.php:44` | `test_restore_with_users_preserves_note_and_portable_reference` | User-data backups retain the owned note and active video but strip local binding. |
| `tests/microsoft_reference_restore_test.php:60` | `test_restore_without_users_keeps_reference_and_excludes_notes` | Configuration-only backups still carry the target while excluding learner notes. |
| `tests/microsoft_reference_restore_test.php:72` | `test_legacy_backup_ignores_a_raw_reference_field` | Older backups without the child cannot import a forged raw local-binding field. |
| `tests/microsoft_reference_restore_test.php:83` | `test_rebackup_of_an_unbound_reference_stays_unbound` | Repeated backups retain portable ids without guessing another site's OAuth service. |
| `tests/microsoft_reference_restore_test.php:99` | `fixture` | Create a prepared activity and one independently owned note without provider calls. |
| `tests/microsoft_reference_restore_test.php:132` | `roundtrip` | Run native controllers and inspect the actual activity XML before restore. |
| `tests/microsoft_reference_restore_test.php:197` | `assert_restored` | Check that restored metadata never changes the active playable source. |
| `tests/microsoft_search_test.php:50` | `setUp` | Contratto ricerca Microsoft personale `setUp`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:64` | `tearDown` | Contratto ricerca Microsoft personale `tearDown`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:74` | `test_query_url_is_fixed_and_odata_escaped` | Contratto ricerca Microsoft personale `test_query_url_is_fixed_and_odata_escaped`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:86` | `test_invalid_queries_are_rejected` | Contratto ricerca Microsoft personale `test_invalid_queries_are_rejected`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:102` | `test_invalid_drive_cannot_control_endpoint` | Contratto ricerca Microsoft personale `test_invalid_drive_cannot_control_endpoint`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:110` | `test_private_candidates_do_not_enter_json` | Contratto ricerca Microsoft personale `test_private_candidates_do_not_enter_json`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:124` | `test_nonlocal_or_nonvideo_entries_are_skipped` | Contratto ricerca Microsoft personale `test_nonlocal_or_nonvideo_entries_are_skipped`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:136` | `test_invalid_video_fields_are_skipped` | Contratto ricerca Microsoft personale `test_invalid_video_fields_are_skipped`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:149` | `test_duplicate_ids_are_deduplicated` | Contratto ricerca Microsoft personale `test_duplicate_ids_are_deduplicated`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:159` | `test_empty_collection_is_a_successful_page` | Contratto ricerca Microsoft personale `test_empty_collection_is_a_successful_page`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:169` | `test_continuation_url_is_not_returned_or_followed` | Contratto ricerca Microsoft personale `test_continuation_url_is_not_returned_or_followed`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:179` | `test_provider_cannot_exceed_requested_page_bound` | Contratto ricerca Microsoft personale `test_provider_cannot_exceed_requested_page_bound`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:189` | `test_search_uses_one_bounded_get_without_post` | Contratto ricerca Microsoft personale `test_search_uses_one_bounded_get_without_post`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:198` | `test_http_failures_are_redacted_without_retry` | Contratto ricerca Microsoft personale `test_http_failures_are_redacted_without_retry`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:212` | `test_transport_errno_is_a_reduced_failure` | Contratto ricerca Microsoft personale `test_transport_errno_is_a_reduced_failure`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:222` | `test_transport_exception_is_redacted` | Contratto ricerca Microsoft personale `test_transport_exception_is_redacted`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:232` | `test_invalid_provider_bodies_are_reduced` | Contratto ricerca Microsoft personale `test_invalid_provider_bodies_are_reduced`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:245` | `test_personal_search_preserves_activity_data` | Contratto ricerca Microsoft personale `test_personal_search_preserves_activity_data`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:269` | `test_invalid_target_stops_before_oauth` | Contratto ricerca Microsoft personale `test_invalid_target_stops_before_oauth`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:278` | `test_missing_configuration_stops_before_factory` | Contratto ricerca Microsoft personale `test_missing_configuration_stops_before_factory`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:287` | `test_disconnected_user_has_no_shared_fallback` | Contratto ricerca Microsoft personale `test_disconnected_user_has_no_shared_fallback`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:307` | `test_teacher_cannot_search_before_factory` | Contratto ricerca Microsoft personale `test_teacher_cannot_search_before_factory`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:319` | `test_form_validates_local_target_fields` | Contratto ricerca Microsoft personale `test_form_validates_local_target_fields`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:331` | `test_get_cannot_submit_search` | Contratto ricerca Microsoft personale `test_get_cannot_submit_search`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:341` | `test_search_form_rejects_invalid_sesskey` | Contratto ricerca Microsoft personale `test_search_form_rejects_invalid_sesskey`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:352` | `test_controller_keeps_private_output_and_guard_order` | Contratto ricerca Microsoft personale `test_controller_keeps_private_output_and_guard_order`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:368` | `test_privacy_declares_search_text_transfer` | Contratto ricerca Microsoft personale `test_privacy_declares_search_text_transfer`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:384` | `row` | Contratto ricerca Microsoft personale `row`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:397` | `body` | Contratto ricerca Microsoft personale `body`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:406` | `guarded_probe` | Contratto ricerca Microsoft personale `guarded_probe`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:417` | `create_issuer` | Contratto ricerca Microsoft personale `create_issuer`; vedere DocBlock e regressioni native. |
| `tests/microsoft_search_test.php:442` | `client` | Contratto ricerca Microsoft personale `client`; vedere DocBlock e regressioni native. |
| `tests/microsoft_user_connection_test.php:50` | `setUp` | Verifica nativa del collegamento personale: setUp. |
| `tests/microsoft_user_connection_test.php:71` | `tearDown` | Verifica nativa del collegamento personale: tearDown. |
| `tests/microsoft_user_connection_test.php:89` | `test_default_factory_uses_core_login_and_a_private_request_marker` | Verifica nativa del collegamento personale: test_default_factory_uses_core_login_and_a_private_request_marker. |
| `tests/microsoft_user_connection_test.php:121` | `test_get_start_is_rejected_before_the_factory` | Verifica nativa del collegamento personale: test_get_start_is_rejected_before_the_factory. |
| `tests/microsoft_user_connection_test.php:130` | `test_bad_sesskey_is_rejected_before_the_factory` | Verifica nativa del collegamento personale: test_bad_sesskey_is_rejected_before_the_factory. |
| `tests/microsoft_user_connection_test.php:139` | `test_start_rejects_injected_authorisation_responses` | Verifica nativa del collegamento personale: test_start_rejects_injected_authorisation_responses. |
| `tests/microsoft_user_connection_test.php:148` | `test_non_administrator_is_denied_before_configuration` | Verifica nativa del collegamento personale: test_non_administrator_is_denied_before_configuration. |
| `tests/microsoft_user_connection_test.php:157` | `test_guest_completion_is_denied_before_pending_state` | Verifica nativa del collegamento personale: test_guest_completion_is_denied_before_pending_state. |
| `tests/microsoft_user_connection_test.php:166` | `test_missing_and_deleted_configuration_is_inert` | Verifica nativa del collegamento personale: test_missing_and_deleted_configuration_is_inert. |
| `tests/microsoft_user_connection_test.php:178` | `test_incomplete_configuration_cannot_construct_a_client` | Verifica nativa del collegamento personale: test_incomplete_configuration_cannot_construct_a_client. |
| `tests/microsoft_user_connection_test.php:199` | `test_untrusted_endpoint_cannot_construct_a_client` | Verifica nativa del collegamento personale: test_untrusted_endpoint_cannot_construct_a_client. |
| `tests/microsoft_user_connection_test.php:214` | `test_already_connected_account_does_not_start_a_round_trip` | Verifica nativa del collegamento personale: test_already_connected_account_does_not_start_a_round_trip. |
| `tests/microsoft_user_connection_test.php:227` | `test_matching_completion_uses_personal_core_and_consumes_the_marker` | Verifica nativa del collegamento personale: test_matching_completion_uses_personal_core_and_consumes_the_marker. |
| `tests/microsoft_user_connection_test.php:248` | `test_completed_callback_cannot_be_replayed` | Verifica nativa del collegamento personale: test_completed_callback_cannot_be_replayed. |
| `tests/microsoft_user_connection_test.php:260` | `test_callback_still_requires_a_valid_sesskey` | Verifica nativa del collegamento personale: test_callback_still_requires_a_valid_sesskey. |
| `tests/microsoft_user_connection_test.php:273` | `test_wrong_nonce_is_inert_and_preserves_the_legitimate_request` | Verifica nativa del collegamento personale: test_wrong_nonce_is_inert_and_preserves_the_legitimate_request. |
| `tests/microsoft_user_connection_test.php:286` | `test_expired_or_different_user_markers_are_inert` | Verifica nativa del collegamento personale: test_expired_or_different_user_markers_are_inert. |
| `tests/microsoft_user_connection_test.php:302` | `test_denied_callback_never_redeems_or_refreshes_tokens` | Verifica nativa del collegamento personale: test_denied_callback_never_redeems_or_refreshes_tokens. |
| `tests/microsoft_user_connection_test.php:316` | `test_changed_issuer_is_rejected_before_the_factory` | Verifica nativa del collegamento personale: test_changed_issuer_is_rejected_before_the_factory. |
| `tests/microsoft_user_connection_test.php:329` | `test_disabled_issuer_is_rechecked_on_return` | Verifica nativa del collegamento personale: test_disabled_issuer_is_rechecked_on_return. |
| `tests/microsoft_user_connection_test.php:342` | `test_oauth_exceptions_are_redacted` | Verifica nativa del collegamento personale: test_oauth_exceptions_are_redacted. |
| `tests/microsoft_user_connection_test.php:361` | `test_login_url_protocol_fields_cannot_be_overridden` | Verifica nativa del collegamento personale: test_login_url_protocol_fields_cannot_be_overridden. |
| `tests/microsoft_user_connection_test.php:386` | `test_new_attempt_invalidates_the_earlier_round_trip` | Verifica nativa del collegamento personale: test_new_attempt_invalidates_the_earlier_round_trip. |
| `tests/microsoft_user_connection_test.php:401` | `test_unconnected_callback_is_not_reported_as_success` | Verifica nativa del collegamento personale: test_unconnected_callback_is_not_reported_as_success. |
| `tests/microsoft_user_connection_test.php:416` | `inert_service` | Verifica nativa del collegamento personale: inert_service. |
| `tests/microsoft_user_connection_test.php:427` | `connected_service` | Verifica nativa del collegamento personale: connected_service. |
| `tests/microsoft_user_connection_test.php:437` | `response_client` | Verifica nativa del collegamento personale: response_client. |
| `tests/microsoft_user_connection_test.php:451` | `start` | Verifica nativa del collegamento personale: start. |
| `tests/microsoft_user_connection_test.php:463` | `create_issuer` | Verifica nativa del collegamento personale: create_issuer. |
| `tests/microsoft_user_probe_test.php:47` | `setUp` | Verifica nativa Microsoft personale: setUp. |
| `tests/microsoft_user_probe_test.php:60` | `tearDown` | Verifica nativa Microsoft personale: tearDown. |
| `tests/microsoft_user_probe_test.php:70` | `test_user_readiness_does_not_require_a_system_account` | Verifica nativa Microsoft personale: test_user_readiness_does_not_require_a_system_account. |
| `tests/microsoft_user_probe_test.php:88` | `test_user_readiness_retains_service_guards` | Verifica nativa Microsoft personale: test_user_readiness_retains_service_guards. |
| `tests/microsoft_user_probe_test.php:106` | `test_http_site_is_rejected_before_oauth` | Verifica nativa Microsoft personale: test_http_site_is_rejected_before_oauth. |
| `tests/microsoft_user_probe_test.php:119` | `test_missing_and_deleted_issuers_are_inert` | Verifica nativa Microsoft personale: test_missing_and_deleted_issuers_are_inert. |
| `tests/microsoft_user_probe_test.php:129` | `test_invalid_targets_are_inert` | Verifica nativa Microsoft personale: test_invalid_targets_are_inert. |
| `tests/microsoft_user_probe_test.php:141` | `test_untrusted_identity_endpoint_is_inert` | Verifica nativa Microsoft personale: test_untrusted_identity_endpoint_is_inert. |
| `tests/microsoft_user_probe_test.php:156` | `test_missing_personal_client_never_falls_back_to_system` | Verifica nativa Microsoft personale: test_missing_personal_client_never_falls_back_to_system. |
| `tests/microsoft_user_probe_test.php:179` | `test_unconnected_user_never_queries_graph` | Verifica nativa Microsoft personale: test_unconnected_user_never_queries_graph. |
| `tests/microsoft_user_probe_test.php:194` | `test_connected_user_video_metadata_is_redacted` | Verifica nativa Microsoft personale: test_connected_user_video_metadata_is_redacted. |
| `tests/microsoft_user_probe_test.php:224` | `test_graph_denial_does_not_retry_another_account` | Verifica nativa Microsoft personale: test_graph_denial_does_not_retry_another_account. |
| `tests/microsoft_user_probe_test.php:237` | `test_oauth_exception_is_redacted` | Verifica nativa Microsoft personale: test_oauth_exception_is_redacted. |
| `tests/microsoft_user_probe_test.php:251` | `test_course_teacher_is_rejected_before_configuration` | Verifica nativa Microsoft personale: test_course_teacher_is_rejected_before_configuration. |
| `tests/microsoft_user_probe_test.php:263` | `test_guest_is_rejected_before_configuration` | Verifica nativa Microsoft personale: test_guest_is_rejected_before_configuration. |
| `tests/microsoft_user_probe_test.php:272` | `test_form_account_context_is_allowlisted` | Verifica nativa Microsoft personale: test_form_account_context_is_allowlisted. |
| `tests/microsoft_user_probe_test.php:288` | `test_personal_account_post_preserves_choice` | Verifica nativa Microsoft personale: test_personal_account_post_preserves_choice. |
| `tests/microsoft_user_probe_test.php:298` | `test_default_factory_does_not_reference_system_credentials` | Verifica nativa Microsoft personale: test_default_factory_does_not_reference_system_credentials. |
| `tests/microsoft_user_probe_test.php:318` | `inert_probe` | Verifica nativa Microsoft personale: inert_probe. |
| `tests/microsoft_user_probe_test.php:331` | `response_client` | Verifica nativa Microsoft personale: response_client. |
| `tests/microsoft_user_probe_test.php:347` | `create_issuer` | Verifica nativa Microsoft personale: create_issuer. |
| `tests/microsoft_video_link_test.php:47` | `setUp` | Verifica nativa pagina Microsoft: setUp. |
| `tests/microsoft_video_link_test.php:60` | `tearDown` | Verifica nativa pagina Microsoft: tearDown. |
| `tests/microsoft_video_link_test.php:70` | `test_supported_page_urls_are_not_rewritten` | Verifica nativa pagina Microsoft: test_supported_page_urls_are_not_rewritten. |
| `tests/microsoft_video_link_test.php:86` | `test_unsafe_page_destinations_are_rejected` | Verifica nativa pagina Microsoft: test_unsafe_page_destinations_are_rejected. |
| `tests/microsoft_video_link_test.php:107` | `test_bearer_query_parameters_are_rejected` | Verifica nativa pagina Microsoft: test_bearer_query_parameters_are_rejected. |
| `tests/microsoft_video_link_test.php:118` | `test_serialisation_never_exposes_the_private_url` | Verifica nativa pagina Microsoft: test_serialisation_never_exposes_the_private_url. |
| `tests/microsoft_video_link_test.php:134` | `test_graph_link_uses_one_bounded_metadata_get` | Verifica nativa pagina Microsoft: test_graph_link_uses_one_bounded_metadata_get. |
| `tests/microsoft_video_link_test.php:148` | `test_graph_link_requires_a_video_item` | Verifica nativa pagina Microsoft: test_graph_link_requires_a_video_item. |
| `tests/microsoft_video_link_test.php:158` | `test_graph_link_rejects_invalid_target_before_http` | Verifica nativa pagina Microsoft: test_graph_link_rejects_invalid_target_before_http. |
| `tests/microsoft_video_link_test.php:168` | `test_graph_link_requires_valid_video_metadata` | Verifica nativa pagina Microsoft: test_graph_link_requires_valid_video_metadata. |
| `tests/microsoft_video_link_test.php:184` | `test_missing_or_non_string_web_url_is_unavailable` | Verifica nativa pagina Microsoft: test_missing_or_non_string_web_url_is_unavailable. |
| `tests/microsoft_video_link_test.php:196` | `test_graph_link_validates_the_returned_destination` | Verifica nativa pagina Microsoft: test_graph_link_validates_the_returned_destination. |
| `tests/microsoft_video_link_test.php:207` | `test_graph_errors_keep_the_existing_diagnostic_contract` | Verifica nativa pagina Microsoft: test_graph_errors_keep_the_existing_diagnostic_contract. |
| `tests/microsoft_video_link_test.php:224` | `test_invalid_and_oversized_graph_responses_are_rejected` | Verifica nativa pagina Microsoft: test_invalid_and_oversized_graph_responses_are_rejected. |
| `tests/microsoft_video_link_test.php:238` | `test_personal_link_guards_are_inert` | Verifica nativa pagina Microsoft: test_personal_link_guards_are_inert. |
| `tests/microsoft_video_link_test.php:251` | `test_personal_link_never_falls_back_after_a_denial` | Verifica nativa pagina Microsoft: test_personal_link_never_falls_back_after_a_denial. |
| `tests/microsoft_video_link_test.php:269` | `test_personal_link_retains_activity_data_and_no_tracking_claim` | Verifica nativa pagina Microsoft: test_personal_link_retains_activity_data_and_no_tracking_claim. |
| `tests/microsoft_video_link_test.php:295` | `test_non_administrators_cannot_resolve_provider_links` | Verifica nativa pagina Microsoft: test_non_administrators_cannot_resolve_provider_links. |
| `tests/microsoft_video_link_test.php:307` | `test_guests_are_denied_before_target_validation` | Verifica nativa pagina Microsoft: test_guests_are_denied_before_target_validation. |
| `tests/microsoft_video_link_test.php:316` | `test_personal_oauth_failure_keeps_the_link_private` | Verifica nativa pagina Microsoft: test_personal_oauth_failure_keeps_the_link_private. |
| `tests/microsoft_video_link_test.php:330` | `test_form_link_action_has_stricter_requirements` | Verifica nativa pagina Microsoft: test_form_link_action_has_stricter_requirements. |
| `tests/microsoft_video_link_test.php:346` | `test_controller_keeps_the_handoff_separate_from_json_and_tracking` | Verifica nativa pagina Microsoft: test_controller_keeps_the_handoff_separate_from_json_and_tracking. |
| `tests/microsoft_video_link_test.php:369` | `create_issuer` | Verifica nativa pagina Microsoft: create_issuer. |
| `tests/microsoft_video_link_test.php:392` | `video_body` | Verifica nativa pagina Microsoft: video_body. |
| `tests/microsoft_video_link_test.php:408` | `response_client` | Verifica nativa pagina Microsoft: response_client. |
| `tests/microsoft_video_reference_test.php:45` | `setUp` | Contratto identità Microsoft riutilizzabile `setUp`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:59` | `tearDown` | Contratto identità Microsoft riutilizzabile `tearDown`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:69` | `test_reference_roundtrip_preserves_opaque_identity` | Contratto identità Microsoft riutilizzabile `test_reference_roundtrip_preserves_opaque_identity`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:83` | `test_reordered_json_whitespace_is_accepted` | Contratto identità Microsoft riutilizzabile `test_reordered_json_whitespace_is_accepted`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:91` | `test_invalid_json_and_non_string_inputs_are_rejected` | Contratto identità Microsoft riutilizzabile `test_invalid_json_and_non_string_inputs_are_rejected`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:104` | `test_exact_fields_exclude_credentials_and_provider_urls` | Contratto identità Microsoft riutilizzabile `test_exact_fields_exclude_credentials_and_provider_urls`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:118` | `test_version_and_provider_types_are_strict` | Contratto identità Microsoft riutilizzabile `test_version_and_provider_types_are_strict`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:130` | `test_issuer_type_and_range_are_restricted` | Contratto identità Microsoft riutilizzabile `test_issuer_type_and_range_are_restricted`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:139` | `test_unsafe_or_missing_resource_ids_are_rejected` | Contratto identità Microsoft riutilizzabile `test_unsafe_or_missing_resource_ids_are_rejected`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:150` | `test_selected_issuer_must_match` | Contratto identità Microsoft riutilizzabile `test_selected_issuer_must_match`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:160` | `test_successful_result_offers_only_identity` | Contratto identità Microsoft riutilizzabile `test_successful_result_offers_only_identity`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:177` | `test_unsuccessful_or_shared_results_do_not_offer_reference` | Contratto identità Microsoft riutilizzabile `test_unsuccessful_or_shared_results_do_not_offer_reference`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:197` | `test_reference_form_supports_existing_personal_actions` | Contratto identità Microsoft riutilizzabile `test_reference_form_supports_existing_personal_actions`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:207` | `test_reference_form_requires_personal_account` | Contratto identità Microsoft riutilizzabile `test_reference_form_requires_personal_account`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:215` | `test_invalid_mode_or_reference_cannot_fall_back_to_manual_ids` | Contratto identità Microsoft riutilizzabile `test_invalid_mode_or_reference_cannot_fall_back_to_manual_ids`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:229` | `test_reference_form_rejects_another_service` | Contratto identità Microsoft riutilizzabile `test_reference_form_rejects_another_service`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:239` | `test_manual_target_contract_is_retained` | Contratto identità Microsoft riutilizzabile `test_manual_target_contract_is_retained`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:249` | `test_reference_target_keeps_operation_and_exact_ids` | Contratto identità Microsoft riutilizzabile `test_reference_target_keeps_operation_and_exact_ids`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:265` | `test_target_resolution_rechecks_changed_issuer` | Contratto identità Microsoft riutilizzabile `test_target_resolution_rechecks_changed_issuer`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:277` | `test_get_cannot_submit_reference_input` | Contratto identità Microsoft riutilizzabile `test_get_cannot_submit_reference_input`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:287` | `test_reference_post_requires_a_valid_sesskey` | Contratto identità Microsoft riutilizzabile `test_reference_post_requires_a_valid_sesskey`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:299` | `test_controller_keeps_guards_and_separate_escaped_reference` | Contratto identità Microsoft riutilizzabile `test_controller_keeps_guards_and_separate_escaped_reference`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:315` | `test_repeated_reference_resolution_requests_fresh_previews` | Contratto identità Microsoft riutilizzabile `test_repeated_reference_resolution_requests_fresh_previews`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:346` | `test_reference_reuse_does_not_recover_an_old_url_after_denial` | Contratto identità Microsoft riutilizzabile `test_reference_reuse_does_not_recover_an_old_url_after_denial`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:366` | `test_reference_is_not_an_administration_access_grant` | Contratto identità Microsoft riutilizzabile `test_reference_is_not_an_administration_access_grant`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:385` | `reference` | Contratto identità Microsoft riutilizzabile `reference`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:397` | `reference_data` | Contratto identità Microsoft riutilizzabile `reference_data`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:409` | `assert_invalid` | Contratto identità Microsoft riutilizzabile `assert_invalid`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:423` | `create_issuer` | Contratto identità Microsoft riutilizzabile `create_issuer`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:447` | `preview_client` | Contratto identità Microsoft riutilizzabile `preview_client`; vedere DocBlock e regressioni native. |
| `tests/microsoft_video_reference_test.php:480` | `transport_options` | Contratto identità Microsoft riutilizzabile `transport_options`; vedere DocBlock e regressioni native. |
| `tests/mod_form_validation_test.php:34` | `test_media_source_errors_preserve_required_inputs` | Funzione/metodo PHP `test_media_source_errors_preserve_required_inputs`; DocBlock e chiamanti definiscono il contratto corrente. |
| `tests/mod_form_validation_test.php:59` | `test_missing_timed_text_files_have_distinct_errors` | Funzione/metodo PHP `test_missing_timed_text_files_have_distinct_errors`; DocBlock e chiamanti definiscono il contratto corrente. |
| `tests/mod_form_validation_test.php:74` | `test_reaction_file_error_depends_on_enablement` | Funzione/metodo PHP `test_reaction_file_error_depends_on_enablement`; DocBlock e chiamanti definiscono il contratto corrente. |
| `tests/mod_form_validation_test.php:94` | `test_reaction_rows_preserve_error_order_and_configuration_requirement` | Verifica ordine degli errori, configurazione completa e icone file disabilitate su più righe. |
| `tests/playback_recovery_test.php:37` | `test_contiguous_long_pause_has_elapsed_server_evidence` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:45` | `test_forged_wallclock_does_not_recover_insufficient_server_time` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:55` | `test_segment_without_handshake_is_not_promoted` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:62` | `test_another_session_handshake_excludes_stale_rows` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:72` | `test_terminal_boundary_requires_a_fresh_handshake` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:83` | `test_fresh_handshake_after_pause_can_recover_rewatch` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:92` | `test_unwatched_forward_jump_remains_rejected` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:100` | `test_short_rejections_are_not_misclassified_as_starvation` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:108` | `test_two_candidates_cannot_spend_the_same_elapsed_time_twice` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:117` | `test_invalid_rate_and_over_duration_are_not_recovered` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:130` | `test_explicit_recalculation_appends_repairs_without_mutating_originals` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:189` | `row` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/playback_recovery_test.php:204` | `ids` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/player_resume_completion_alert_contract_test.php:37` | `test_all_providers_clamp_resume_to_validated_frontier` | Funzione/metodo PHP nominato `test_all_providers_clamp_resume_to_validated_frontier`; vedere DocBlock sorgente e chiamanti per il contratto corrente. |
| `tests/player_resume_completion_alert_contract_test.php:54` | `test_direct_replay_precedes_automatic_resume_for_all_providers` | Funzione/metodo PHP nominato `test_direct_replay_precedes_automatic_resume_for_all_providers`; vedere DocBlock sorgente e chiamanti per il contratto corrente. |
| `tests/player_resume_completion_alert_contract_test.php:88` | `test_completion_mutations_synchronise_moodle_state` | Funzione/metodo PHP nominato `test_completion_mutations_synchronise_moodle_state`; vedere DocBlock sorgente e chiamanti per il contratto corrente. |
| `tests/player_resume_completion_alert_contract_test.php:117` | `test_completion_transitions_avoid_redundant_events_and_writes` | Funzione/metodo PHP nominato `test_completion_transitions_avoid_redundant_events_and_writes`; vedere DocBlock sorgente e chiamanti per il contratto corrente. |
| `tests/player_resume_completion_alert_contract_test.php:133` | `test_persistent_notices_coexist_with_transient_status_messages` | Funzione/metodo PHP nominato `test_persistent_notices_coexist_with_transient_status_messages`; vedere DocBlock sorgente e chiamanti per il contratto corrente. |
| `tests/privacy_exporter_test.php:40` | `test_state_segments_and_reactions_export_without_removed_personal_content` | Implementa `test_state_segments_and_reactions_export_without_removed_personal_content` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/privacy_exporter_test.php:126` | `test_event_chunks_keep_insertion_order_and_separate_counters` | Verifica blocchi da 500 e contatori indipendenti. |
| `tests/privacy_exporter_test.php:158` | `create_activity` | Crea un contesto modulo reale per i test privacy. |
| `tests/privacy_exporter_test.php:189` | `insert_event` | Crea una interazione con utente, tipo e stato specifici. |
| `tests/privacy_manager_test.php:37` | `test_cleanup_deletes_expired_rows_and_rebuilds_state` | Callable PHP `test_cleanup_deletes_expired_rows_and_rebuilds_state`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:138` | `test_cleanup_removes_state_when_no_retained_inputs_remain` | Callable PHP `test_cleanup_removes_state_when_no_retained_inputs_remain`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:178` | `test_cleanup_preserves_recent_playback_guard` | Callable PHP `test_cleanup_preserves_recent_playback_guard`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:231` | `test_user_erasure_after_retention_keeps_shared_activity_files` | Callable PHP `test_user_erasure_after_retention_keeps_shared_activity_files`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:289` | `test_unlimited_retention_purges_only_legacy_pseudonymous_rows` | Callable PHP `test_unlimited_retention_purges_only_legacy_pseudonymous_rows`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:334` | `create_test_activity` | Callable PHP `create_test_activity`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:374` | `insert_segment` | Callable PHP `insert_segment`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:413` | `insert_interaction` | Callable PHP `insert_interaction`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:452` | `insert_integrity` | Callable PHP `insert_integrity`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/privacy_manager_test.php:483` | `insert_acknowledgement` | Callable PHP `insert_acknowledgement`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/provider_connection_test.php:42` | `setUp` | Callable `setUp` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:53` | `tearDown` | Callable `tearDown` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:62` | `test_unconfigured_connection_is_inert` | Callable `test_unconfigured_connection_is_inert` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:74` | `test_deleted_issuer_is_reported` | Callable `test_deleted_issuer_is_reported` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:85` | `test_disabled_service_is_incomplete` | Callable `test_disabled_service_is_incomplete` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:96` | `test_wrong_provider_type_is_rejected_by_readiness` | Callable `test_wrong_provider_type_is_rejected_by_readiness` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:107` | `test_service_usage_restrictions_are_respected` | Callable `test_service_usage_restrictions_are_respected` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:120` | `test_missing_client_credentials_are_incomplete` | Callable `test_missing_client_credentials_are_incomplete` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:130` | `test_missing_system_account_is_incomplete` | Callable `test_missing_system_account_is_incomplete` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:142` | `test_http_site_is_incomplete` | Callable `test_http_site_is_incomplete` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:154` | `test_endpoint_configuration_is_checked` | Callable `test_endpoint_configuration_is_checked` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:170` | `test_complete_configuration_is_read_only_and_redacted` | Callable `test_complete_configuration_is_read_only_and_redacted` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:195` | `test_unknown_provider_is_rejected` | Callable `test_unknown_provider_is_rejected` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_connection_test.php:206` | `create_issuer` | Callable `create_issuer` per verifica locale della configurazione OAuth e relative regressioni; nessuna operazione HTTP provider. |
| `tests/provider_loader_contract_test.php:35` | `test_vimeo_loaders_use_requirejs_without_global_define_mutation` | Funzione/metodo PHP nominato `test_vimeo_loaders_use_requirejs_without_global_define_mutation`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_loader_contract_test.php:51` | `test_provider_loader_promises_reset_after_rejection` | Funzione/metodo PHP nominato `test_provider_loader_promises_reset_after_rejection`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_loader_contract_test.php:66` | `test_youtube_duration_probe_waits_for_metadata_after_ready` | Verifica che il rilevamento durata YouTube nel form attenda i metadati ritardati e liberi il polling. |
| `tests/provider_loader_contract_test.php:94` | `test_vimeo_requirejs_result_is_used_as_player_constructor` | Funzione/metodo PHP nominato `test_vimeo_requirejs_result_is_used_as_player_constructor`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_loader_contract_test.php:110` | `test_provider_behat_sdk_doubles_are_strictly_gated_and_loaded_first` | Verifica che i doppi SDK YouTube/Vimeo locali siano solo Behat, vincolati agli identificatori e caricati prima degli adapter di produzione. |
| `tests/provider_seek_snapshot_contract_test.php:35` | `test_youtube_blocked_seek_snapshots_pre_seek_position_before_rollback` | Funzione/metodo PHP nominato `test_youtube_blocked_seek_snapshots_pre_seek_position_before_rollback`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_seek_snapshot_contract_test.php:56` | `test_html5_blocked_seek_snapshots_pre_seek_position_before_rollback` | Funzione/metodo PHP nominato `test_html5_blocked_seek_snapshots_pre_seek_position_before_rollback`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_seek_snapshot_contract_test.php:77` | `test_vimeo_user_seek_retains_pre_seek_position_for_seek_resolution` | Funzione/metodo PHP nominato `test_vimeo_user_seek_retains_pre_seek_position_for_seek_resolution`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/provider_seek_snapshot_contract_test.php:104` | `test_all_providers_wire_rollback_safe_timestamp_to_personal_actions` | Funzione/metodo PHP nominato `test_all_providers_wire_rollback_safe_timestamp_to_personal_actions`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/random_pause_policy_test.php:37` | `test_automatic_thirds_use_saved_duration_with_operational_limits` | Verifica terzi, arrotondamento e limiti per video brevi/lunghi senza alterare la durata. |
| `tests/random_pause_policy_test.php:57` | `test_zero_or_invalid_duration_uses_site_fallback` | Verifica la riserva sito con durata zero, negativa o non finita. |
| `tests/random_pause_policy_test.php:71` | `test_independent_and_fixed_overrides_take_precedence` | Verifica limiti indipendenti, adeguamento del limite automatico e intervalli fissi. |
| `tests/random_pause_policy_test.php:91` | `test_raw_overrides_reject_invalid_input` | Verifica rifiuto di frazioni, negativi, testo e valori fuori intervallo senza troncamento silenzioso. |
| `tests/random_pause_policy_test.php:106` | `test_form_validation_preserves_optional_bounds_and_reports_errors` | Esercita la validazione form reale per valori facoltativi, errori di campo e limiti invertiti. |
| `tests/random_pause_policy_test.php:124` | `test_import_normalisation_preserves_automatic_and_orders_manual_values` | Verifica riparazione difensiva import con valori automatici conservati e coppie manuali ordinate. |
| `tests/random_pause_policy_test.php:137` | `test_activity_create_and_update_persist_policy_without_changing_duration` | Esegue creazione/aggiornamento attività e verifica persistenza senza cambiare durata o soglia di completamento. |
| `tests/random_pause_policy_test.php:167` | `test_activity_duplication_preserves_manual_and_automatic_policy` | Esegue la duplicazione Moodle con backup/restore reale e controlla limiti manuali/automatici conservati. |
| `tests/random_pause_policy_test.php:196` | `test_attention_fixture_half_speed_requires_an_explicit_allowed_rate` | Verifica sulla persistenza reale che 0,5x richieda la selezione esplicita fra le velocità autorizzate. |
| `tests/release_hygiene_contract_test.php:35` | `test_shared_php_libraries_reject_direct_access` | Verifica che le librerie condivise lato scrittura conservino il guard Moodle standard contro l'accesso diretto. |
| `tests/release_hygiene_contract_test.php:51` | `test_csv_export_format_strings_have_explicit_context` | Funzione/metodo PHP nominato `test_csv_export_format_strings_have_explicit_context`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:69` | `test_environment_italian_feedback_uses_utf8` | Funzione/metodo PHP nominato `test_environment_italian_feedback_uses_utf8`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:85` | `test_readmes_and_changelog_track_current_release` | Funzione/metodo PHP nominato `test_readmes_and_changelog_track_current_release`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:125` | `test_current_documentation_tracks_release` | Funzione/metodo PHP nominato `test_current_documentation_tracks_release`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:180` | `test_activity_icon_assets_cover_png_and_svg_renderers` | Funzione/metodo PHP nominato `test_activity_icon_assets_cover_png_and_svg_renderers`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:199` | `test_phpunit_coverage_metadata_uses_attributes` | Funzione/metodo PHP nominato `test_phpunit_coverage_metadata_uses_attributes`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:220` | `test_maintained_language_packs_share_keys_and_placeholders` | Funzione/metodo PHP nominato `test_maintained_language_packs_share_keys_and_placeholders`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:272` | `test_privacy_summaries_keep_parallel_section_structure` | Funzione/metodo PHP nominato `test_privacy_summaries_keep_parallel_section_structure`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/release_hygiene_contract_test.php:293` | `test_generated_reports_are_absent_and_export_ignored` | Impedisce che evidenza CI/server generata entri nell'albero di release e protegge entrambe le regole di esclusione distribuite. |
| `tests/report_access_test.php:37` | `test_aggregate_only_role_keeps_individual_access_separate` | Callable PHP `test_aggregate_only_role_keeps_individual_access_separate`; contratto comportamentale per accesso delegato solo aggregato. |
| `tests/report_access_test.php:59` | `test_individual_view_implies_aggregate_view_without_export_permissions` | Callable PHP `test_individual_view_implies_aggregate_view_without_export_permissions`; contratto comportamentale per separare vista ed export. |
| `tests/report_access_test.php:79` | `test_legacy_viewreport_remains_full_access` | Callable PHP `test_legacy_viewreport_remains_full_access`; contratto di retrocompatibilità per i ruoli report storici. |
| `tests/report_contract_test.php:35` | `test_student_report_contains_reaction_replay_section` | Callable PHP `test_student_report_contains_reaction_replay_section`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:48` | `test_instance_analytics_uses_capability_aware_privacy_threshold` | Callable PHP `test_instance_analytics_uses_capability_aware_privacy_threshold`; contratto statico per Analytics di istanza esatti o soggetti a soglia. |
| `tests/report_contract_test.php:71` | `test_report_controller_enforces_granular_report_capabilities` | Callable PHP `test_report_controller_enforces_granular_report_capabilities`; contratto statico del controller sui gate granulari di vista/export report. |
| `tests/report_contract_test.php:107` | `test_granular_report_capabilities_clone_legacy_assignments` | Callable PHP `test_granular_report_capabilities_clone_legacy_assignments`; contratto statico di upgrade che preserva le assegnazioni personalizzate dei ruoli report legacy. |
| `tests/report_contract_test.php:133` | `test_report_confirmation_uses_supported_modal_api` | Callable PHP `test_report_confirmation_uses_supported_modal_api`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:146` | `test_custom_csv_event_rows_delegate_to_writer` | Callable PHP `test_custom_csv_event_rows_delegate_to_writer`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/report_contract_test.php:158` | `test_custom_csv_export_supports_private_bookmark_counts` | Callable PHP `test_custom_csv_export_supports_private_bookmark_counts`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:174` | `test_custom_csv_event_writer_receives_module_context` | Callable PHP `test_custom_csv_event_writer_receives_module_context`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/report_contract_test.php:190` | `test_student_grade_visibility_depends_on_participation_not_report_access` | Callable PHP `test_student_grade_visibility_depends_on_participation_not_report_access`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:208` | `test_student_grade_label_uses_plugin_string` | Callable PHP `test_student_grade_label_uses_plugin_string`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:218` | `test_provider_and_integrity_notices_share_one_alert` | Callable PHP `test_provider_and_integrity_notices_share_one_alert`; contratto statico di regressione per il controller del report docente. |
| `tests/report_contract_test.php:238` | `test_report_helpers_are_extracted_from_controller` | Contratto statico per i confini mirati di supporto e filtro temporale del report. |
| `tests/report_contract_test.php:333` | `test_analytics_rendering_is_extracted_from_report_controller` | Callable PHP `test_analytics_rendering_is_extracted_from_report_controller`; contratto statico di regressione per il controller del report docente. |
| `tests/report_support_test.php:41` | `test_user_label_respects_email_visibility` | Callable PHP `test_user_label_respects_email_visibility`; copertura comportamentale degli helper di supporto report estratti. |
| `tests/report_support_test.php:61` | `test_tabs_preserve_capability_dependent_set` | Callable PHP `test_tabs_preserve_capability_dependent_set`; copertura comportamentale degli helper di supporto report estratti. |
| `tests/report_support_test.php:77` | `test_empty_scope_conditions_remain_deny_all` | Callable PHP `test_empty_scope_conditions_remain_deny_all`; copertura comportamentale degli helper di supporto report estratti. |
| `tests/report_support_test.php:90` | `test_analytics_prefers_state_fallback_preserves_selection_rules` | Callable PHP `test_analytics_prefers_state_fallback_preserves_selection_rules`; copertura comportamentale della priorità viewer e dell'epsilon stretto nella selezione fallback state. |
| `tests/report_support_test.php:115` | `test_analytics_highlights_preserve_report_semantics` | Callable PHP `test_analytics_highlights_preserve_report_semantics`; copertura comportamentale per filtro, ordinamento, discontinuità e limite top-five degli highlight Analytics estratti. |
| `tests/report_support_test.php:147` | `test_analytics_acknowledgement_timing_counts_preserve_policy_buckets` | Callable PHP `test_analytics_acknowledgement_timing_counts_preserve_policy_buckets`; copertura comportamentale del conteggio timing estratto per la presa visione. |
| `tests/report_support_test.php:167` | `test_analytics_reaction_condition_preserves_scope_and_provider_filter` | Callable PHP `test_analytics_reaction_condition_preserves_scope_and_provider_filter`; copertura comportamentale del filtro scope/evento/provider estratto per le reazioni Analytics. |
| `tests/report_support_test.php:202` | `test_analytics_bookmark_condition_preserves_scope_and_provider_filter` | Callable PHP `test_analytics_bookmark_condition_preserves_scope_and_provider_filter`; copertura comportamentale del filtro scope/evento/provider estratto per i bookmark Analytics. |
| `tests/report_support_test.php:236` | `test_analytics_integrity_condition_preserves_scope_and_provider_filter` | Callable PHP `test_analytics_integrity_condition_preserves_scope_and_provider_filter`; copertura comportamentale del filtro scope/provider estratto per gli Analytics integrity. |
| `tests/report_support_test.php:266` | `test_analytics_state_condition_preserves_scope_and_provider_filter` | Callable PHP `test_analytics_state_condition_preserves_scope_and_provider_filter`; copertura comportamentale che vincola la parentesizzazione dell'intero scope per il filtro provider Analytics state. |
| `tests/report_support_test.php:296` | `test_analytics_segment_condition_preserves_scope_and_provider_filter` | PHP callable `test_analytics_segment_condition_preserves_scope_and_provider_filter`; copertura comportamentale per lo scope/filtro provider Analytics dei segmenti validati estratto. |
| `tests/report_support_test.php:329` | `test_reaction_event_condition_preserves_filters_and_scope` | Callable PHP `test_reaction_event_condition_preserves_filters_and_scope`; copertura comportamentale della costruzione SQL/parametri estratta per gli eventi di reazione standard. |
| `tests/report_support_test.php:377` | `test_bookmark_event_condition_preserves_filters_and_scope` | Callable PHP `test_bookmark_event_condition_preserves_filters_and_scope`; copertura comportamentale della costruzione SQL/parametri estratta per gli eventi bookmark standard. |
| `tests/report_support_test.php:421` | `test_integrity_event_condition_preserves_filters_and_scope` | Callable PHP `test_integrity_event_condition_preserves_filters_and_scope`; copertura comportamentale della costruzione SQL/parametri estratta per gli eventi integrity standard. |
| `tests/report_support_test.php:464` | `test_note_user_condition_preserves_scope_and_optional_user` | Callable PHP `test_note_user_condition_preserves_scope_and_optional_user`; copertura comportamentale della costruzione SQL/parametri estratta per individuare gli utenti con note personali. |
| `tests/report_support_test.php:500` | `test_note_event_condition_preserves_scope_user_and_creation_bounds` | Callable PHP `test_note_event_condition_preserves_scope_user_and_creation_bounds`; copertura comportamentale della costruzione SQL/parametri estratta per le note personali per-studente. |
| `tests/report_support_test.php:543` | `test_state_condition_preserves_scope_and_optional_user` | Callable PHP `test_state_condition_preserves_scope_and_optional_user`; copertura comportamentale della costruzione SQL/parametri delle righe di stato estratta. |
| `tests/report_support_test.php:575` | `test_segment_user_condition_preserves_scope` | Callable PHP `test_segment_user_condition_preserves_scope`; copertura comportamentale della costruzione SQL/parametri estratta per individuare gli utenti rappresentati nei segmenti. |
| `tests/report_support_test.php:604` | `test_user_options_preserve_source_priority_and_privacy` | Callable PHP `test_user_options_preserve_source_priority_and_privacy`; copertura comportamentale della costruzione estratta delle opzioni utente. |
| `tests/report_support_test.php:636` | `test_cluster_reaction_events_preserves_report_semantics` | Callable PHP `test_cluster_reaction_events_preserves_report_semantics`; copertura comportamentale del clustering reazioni estratto. |
| `tests/report_time_filter_test.php:36` | `test_date_to_timestamp_rejects_invalid_values` | Copertura comportamentale per limiti data report validi, malformati e impossibili. |
| `tests/report_time_filter_test.php:54` | `test_structured_time_components_are_parsed` | Copertura della composizione dei componenti richiesta ore/minuti/secondi. |
| `tests/report_time_filter_test.php:66` | `test_structured_time_rejects_out_of_range_components` | Copertura fail-closed dei limiti strutturati per minuti e secondi. |
| `tests/report_time_filter_test.php:79` | `test_duration_filter_preserves_structured_controls` | Copertura di accessibilità e valori del markup durata strutturato. |
| `tests/report_view_test.php:41` | `setUp` | Carica gli helper canonici dei timestamp video per i servizi di presentazione focalizzati. |
| `tests/report_view_test.php:49` | `test_reaction_summary_preserves_privacy_contract` | Copre la presentazione visibile e soppressa del riepilogo reazioni. |
| `tests/report_view_test.php:71` | `test_heatmap_preserves_privacy_and_reaction_marker_contracts` | Copre intervalli heatmap visibili, parzialmente nascosti e soppressi più i marker reazione. |
| `tests/report_view_test.php:115` | `test_exact_analytics_methodology_omits_privacy_threshold_text` | Copre la metodologia di istanza esatta senza soglia privacy aggregata. |
| `tests/report_view_test.php:131` | `test_retention_chart_explains_full_privacy_suppression` | Copre la spiegazione accessibile di un grafico retention interamente soppresso. |
| `tests/report_view_test.php:149` | `test_retention_chart_preserves_visible_paths_and_privacy_gaps` | Copre percorsi retention visibili contigui separati dai gap privacy. |
| `tests/report_view_test.php:193` | `test_acknowledgement_summary_preserves_privacy_states` | Copre riepiloghi prese visione visibili, con progresso nascosto e interamente nascosti. |
| `tests/report_view_test.php:255` | `test_analytics_interval_uses_canonical_video_timestamp_format` | Copre la formattazione canonica degli intervalli timeline. |
| `tests/report_view_test.php:265` | `test_integrity_summary_states_preserve_messages_and_privacy_table` | Copre gli stati integrità attivo, disattivato e controlli focus senza registrazione. |
| `tests/save_bookmark_test.php:39` | `test_execute_parameters_uses_supported_moodle_parameter_types` | Callable PHP `test_execute_parameters_uses_supported_moodle_parameter_types`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/save_bookmark_test.php:47` | `test_bookmark_validation_prefers_existing_watched_progress` | Callable PHP `test_bookmark_validation_prefers_existing_watched_progress`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/save_bookmark_test.php:62` | `test_execute_keeps_validation_and_security_guards_before_insert` | Contratto sorgente che preserva l'intero ordine di validazione e sicurezza prima della persistenza. |
| `tests/save_bookmark_test.php:93` | `test_bookmark_rate_limit_cannot_be_bypassed_with_multiple_sessions` | Contratto sorgente che preserva lo scope del rate limit per utente/attività tra sessioni. |
| `tests/save_integrity_event_test.php:37` | `test_execute_parameters_uses_supported_moodle_parameter_types` | Callable PHP `test_execute_parameters_uses_supported_moodle_parameter_types`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/save_note_test.php:39` | `source` | Carica il sorgente corrente del servizio note per i contratti sull'ordine di sicurezza. |
| `tests/save_note_test.php:48` | `test_execute_parameters_uses_supported_moodle_parameter_types` | Verifica la dichiarazione dei parametri external Moodle. |
| `tests/save_note_test.php:57` | `test_execute_keeps_validation_and_security_guards_before_insert` | Protegge l'intero ordine di orchestrazione dalla validazione alla persistenza. |
| `tests/save_note_test.php:88` | `test_note_rate_limit_cannot_be_bypassed_with_multiple_sessions` | Protegge il limite note globale per learner e attività. |
| `tests/save_reaction_test.php:42` | `source` | Carica il sorgente reazioni corrente per i contratti di concorrenza e ordine. |
| `tests/save_reaction_test.php:53` | `post_insert_source` | Carica il collaboratore post-insert per i contratti di ordine e mapping della risposta. |
| `tests/save_reaction_test.php:62` | `test_same_displayed_second_is_global_across_reaction_types` | Protegge la finestra duplicati del secondo visibile tra tipi di reazione. |
| `tests/save_reaction_test.php:77` | `test_same_reaction_keeps_three_second_temporal_window` | Protegge le finestre wall-clock e video della stessa reazione. |
| `tests/save_reaction_test.php:91` | `test_different_reactions_are_not_globally_blocked_by_three_second_window` | Mantiene la finestra di tre secondi limitata alla stessa definizione. |
| `tests/save_reaction_test.php:102` | `test_burst_limit_is_ten_in_ten_seconds_and_not_session_scoped` | Protegge il predicato burst per utente/attività tra sessioni. |
| `tests/save_reaction_test.php:119` | `test_reaction_writes_remain_serialised_per_activity_and_user` | Protegge chiave e rilascio del lock Moodle. |
| `tests/save_reaction_test.php:133` | `test_duplicate_reaction_is_soft_ignored` | Mantiene i click duplicati come soft-ignore riusciti. |
| `tests/save_reaction_test.php:150` | `test_execute_keeps_guard_and_persistence_order` | Protegge l'ordine completo dall'ingresso validato all'insert. |
| `tests/save_reaction_test.php:177` | `test_post_insert_pipeline_keeps_side_effect_order` | Protegge l'ordine cache, evento, aggregato e completion dopo l'insert. |
| `tests/save_reaction_test.php:197` | `test_external_response_wraps_post_insert_service_result` | Protegge il mapping stabile della risposta external dopo la delega al collaboratore. |
| `tests/security_followup_test.php:51` | `setUp` | Implementa `setUp` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:70` | `tearDown` | Implementa `tearDown` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:78` | `test_note_erasure_and_legacy_retry_emit_one_content_free_event` | Implementa `test_note_erasure_and_legacy_retry_emit_one_content_free_event` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:96` | `test_bookmark_erasure_and_retry_emit_one_event` | Implementa `test_bookmark_erasure_and_retry_emit_one_event` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:111` | `test_legacy_removed_items_are_erased_without_new_events` | Implementa `test_legacy_removed_items_are_erased_without_new_events` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:126` | `test_foreign_learner_item_is_not_erased` | Implementa `test_foreign_learner_item_is_not_erased` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:141` | `test_wrong_personal_item_type_is_not_erased` | Implementa `test_wrong_personal_item_type_is_not_erased` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:155` | `test_foreign_activity_item_is_not_erased` | Implementa `test_foreign_activity_item_is_not_erased` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:170` | `test_missing_item_retry_does_not_bypass_sesskey` | Implementa `test_missing_item_retry_does_not_bypass_sesskey` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:179` | `test_missing_item_retry_requires_participation` | Implementa `test_missing_item_retry_requires_participation` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:191` | `test_uninstall_completion_api_preserves_neighbouring_activity` | Implementa `test_uninstall_completion_api_preserves_neighbouring_activity` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:211` | `test_orphan_completion_fallback_remains_bounded` | Implementa `test_orphan_completion_fallback_remains_bounded` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:228` | `test_resume_storage_keys_isolate_all_identity_components` | Implementa `test_resume_storage_keys_isolate_all_identity_components` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:255` | `test_analytics_download_form_posts_filters_and_session_key` | Implementa `test_analytics_download_form_posts_filters_and_session_key` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:273` | `test_course_format_section_labels_are_cleaned_at_output` | Implementa `test_course_format_section_labels_are_cleaned_at_output` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_followup_test.php:291` | `insert_item` | Implementa `insert_item` nel servizio o test dedicato; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:44` | `setUp` | Implementa `setUp` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:53` | `test_creation_policy_uses_defaults_and_clears_aliases` | Implementa `test_creation_policy_uses_defaults_and_clears_aliases` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:79` | `test_update_rejects_forged_values_before_file_side_effects` | Implementa `test_update_rejects_forged_values_before_file_side_effects` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:118` | `test_authorised_update_still_changes_protected_fields` | Implementa `test_authorised_update_still_changes_protected_fields` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:137` | `test_zero_duration_cannot_disable_a_locked_percentage` | Implementa `test_zero_duration_cannot_disable_a_locked_percentage` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:159` | `test_reordered_reactions_preserve_requirements_and_enablement` | Implementa `test_reordered_reactions_preserve_requirements_and_enablement` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:187` | `test_removing_a_required_reaction_is_rejected` | Implementa `test_removing_a_required_reaction_is_rejected` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:203` | `test_locked_acknowledgement_keeps_its_required_dependencies` | Implementa `test_locked_acknowledgement_keeps_its_required_dependencies` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:226` | `test_locked_acknowledgement_rejects_an_empty_statement` | Implementa `test_locked_acknowledgement_rejects_an_empty_statement` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:248` | `test_aggregate_dashboard_cannot_request_exact_small_cohorts` | Implementa `test_aggregate_dashboard_cannot_request_exact_small_cohorts` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:272` | `test_course_only_role_without_activity_report_access_gets_no_rows` | Implementa `test_course_only_role_without_activity_report_access_gets_no_rows` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:285` | `test_mixed_module_permissions_resolve_thresholds_independently` | Implementa `test_mixed_module_permissions_resolve_thresholds_independently` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:305` | `test_points_grade_can_be_cleared_without_recording_zero` | Implementa `test_points_grade_can_be_cleared_without_recording_zero` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:322` | `test_scale_grade_can_be_cleared` | Implementa `test_scale_grade_can_be_cleared` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:341` | `test_user_labels_separate_html_from_plain_export_text` | Implementa `test_user_labels_separate_html_from_plain_export_text` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:361` | `test_uninstall_removes_only_owned_groups_without_grades` | Implementa `test_uninstall_removes_only_owned_groups_without_grades` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:381` | `test_core_creation_without_form_enforces_the_same_policy` | Implementa `test_core_creation_without_form_enforces_the_same_policy` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:404` | `test_period_dashboard_masks_a_single_group_member` | Implementa `test_period_dashboard_masks_a_single_group_member` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:430` | `test_grade_repair_rolls_back_a_mid_batch_failure` | Implementa `test_grade_repair_rolls_back_a_mid_batch_failure` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:456` | `__construct` | Implementa `__construct` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:467` | `__call` | Implementa `__call` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:493` | `restricted_teacher` | Implementa `restricted_teacher` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:513` | `edit_data` | Implementa `edit_data` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/security_hardening_test.php:534` | `analytics_fixture` | Implementa `analytics_fixture` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/student_view_contract_test.php:35` | `test_personal_lists_are_native_collapsible_sections` | Protects the three native collapsed learner sections. |
| `tests/student_view_contract_test.php:71` | `test_learner_page_has_stable_vertical_order` | Protects the learner vertical order, active composers and unboxed completion-condition presentation. |
| `tests/teacher_analytics_test.php:35` | `test_period_bounds` | Callable PHP `test_period_bounds`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/teacher_analytics_test.php:45` | `test_dashboard_rows_expose_single_learner_with_exact_threshold` | Callable PHP `test_dashboard_rows_expose_single_learner_with_exact_threshold`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/teacher_analytics_test.php:104` | `test_teacher_dashboard_controller_uses_privacy_aware_counts` | Implementa `test_teacher_dashboard_controller_uses_privacy_aware_counts` per le correzioni di sicurezza e i test dedicati; vedere PHPDoc e chiamanti. |
| `tests/timed_text_test.php:35` | `test_language_from_filename_accepts_bcp47_like_names` | Callable PHP `test_language_from_filename_accepts_bcp47_like_names`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/timed_text_test.php:45` | `test_is_valid_vtt_content_checks_signature_and_size` | Callable PHP `test_is_valid_vtt_content_checks_signature_and_size`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/timed_text_test.php:55` | `test_file_options_enforce_vtt_limits` | Callable PHP `test_file_options_enforce_vtt_limits`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/timed_text_test.php:67` | `test_canonical_lookups_ignore_legacy_subtitle_file` | Verifica che le API canoniche non leggano mai la vecchia area sottotitoli. |
| `tests/timed_text_test.php:88` | `test_explicit_legacy_fallback_uses_subtitle_file` | Verifica il fallback di compatibilità esplicito quando le aree canoniche sono vuote. |
| `tests/timed_text_test.php:117` | `test_explicit_legacy_fallback_prefers_canonical_files` | Verifica la precedenza di trascrizioni/capitoli canonici sul file sottotitoli legacy. |
| `tests/tracker_test.php:40` | `setUp` | Callable PHP `setUp`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:48` | `test_normalise_interval_clamps_and_rejects_empty_ranges` | Callable PHP `test_normalise_interval_clamps_and_rejects_empty_ranges`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:59` | `test_decode_intervals_filters_invalid_ranges` | Callable PHP `test_decode_intervals_filters_invalid_ranges`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:76` | `test_merge_intervals_and_covered_seconds_are_deterministic` | Callable PHP `test_merge_intervals_and_covered_seconds_are_deterministic`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:91` | `test_simplify_intervals_never_overestimates_coverage` | Callable PHP `test_simplify_intervals_never_overestimates_coverage`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:108` | `test_aggregate_segments_rebuilds_state_values` | Callable PHP `test_aggregate_segments_rebuilds_state_values`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:146` | `test_optional_tail_does_not_add_certified_coverage` | Test di regressione per i tempi del video e la copertura certificata. |
| `tests/tracker_test.php:164` | `test_start_boundary_normalisation_recovers_only_tiny_initial_gap` | Callable PHP `test_start_boundary_normalisation_recovers_only_tiny_initial_gap`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:178` | `test_natural_end_normalisation_is_bounded_and_reason_specific` | Callable PHP `test_natural_end_normalisation_is_bounded_and_reason_specific`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:196` | `test_aggregate_segments_recovers_full_watch_boundary_drift` | Callable PHP `test_aggregate_segments_recovers_full_watch_boundary_drift`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:234` | `test_update_state_recovers_boundary_drift_but_preserves_raw_segment` | Callable PHP `test_update_state_recovers_boundary_drift_but_preserves_raw_segment`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:293` | `test_rebuild_state_recovers_provider_boundary_drift` | Callable PHP `test_rebuild_state_recovers_provider_boundary_drift`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:338` | `test_cap_intervals_limits_count_and_preserves_order` | Callable PHP `test_cap_intervals_limits_count_and_preserves_order`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:357` | `test_aggregate_segments_keeps_exact_coverage_after_interval_cap` | Callable PHP `test_aggregate_segments_keeps_exact_coverage_after_interval_cap`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:377` | `test_server_credit_budget_requires_elapsed_server_time` | Callable PHP `test_server_credit_budget_requires_elapsed_server_time`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:409` | `test_server_credit_tolerance_is_cumulative_and_not_reusable` | Callable PHP `test_server_credit_tolerance_is_cumulative_and_not_reusable`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:432` | `test_server_credit_budget_scales_only_with_validated_rate` | Callable PHP `test_server_credit_budget_scales_only_with_validated_rate`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:456` | `test_forward_interval_guard_rejects_unwatched_jump` | Callable PHP `test_forward_interval_guard_rejects_unwatched_jump`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:469` | `test_watched_time_validation_ignores_unvalidated_raw_segments` | Callable PHP `test_watched_time_validation_ignores_unvalidated_raw_segments`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:498` | `test_segment_request_retry_reuses_persisted_result` | Callable PHP `test_segment_request_retry_reuses_persisted_result`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:601` | `test_playback_credit_is_bound_to_active_session_and_pause_closes_window` | PHP callable `test_playback_credit_is_bound_to_active_session_and_pause_closes_window`; see its DocBlock and callers for parameter, return-value and side-effect details. |
| `tests/tracker_test.php:825` | `test_watched_time_validation_uses_aggregate_state_fallback` | Callable PHP `test_watched_time_validation_uses_aggregate_state_fallback`; DocBlock e chiamanti definiscono parametri, valori restituiti ed effetti. |
| `tests/tracker_test.php:853` | `test_any_session_watched_time_validation_uses_validated_segments` | Funzione/metodo PHP nominato `test_any_session_watched_time_validation_uses_validated_segments`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/tracker_test.php:884` | `test_allowed_forward_seek_requires_validated_interaction_timestamp` | Funzione/metodo PHP nominato `test_allowed_forward_seek_requires_validated_interaction_timestamp`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/tracker_test.php:937` | `test_allowed_forward_seek_rejects_stale_or_different_session_interaction` | Funzione/metodo PHP nominato `test_allowed_forward_seek_rejects_stale_or_different_session_interaction`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/tracking_effects_test.php:37` | `test_budget_rejection_retry_preserves_state_and_audit_row` | Verifica che il replay rifiutato mantenga credito/stato e una sola riga di audit non validata. |
| `tests/tracking_effects_test.php:78` | `test_forward_rejection_keeps_frontier_and_does_not_replay_its_budget_reset` | Verifica frontiera conservata dopo seek rifiutato e replay incapace di azzerare un budget valido successivo. |
| `tests/tracking_effects_test.php:118` | `test_live_interval_cap_rebuild_preserves_exact_validated_coverage` | Verifica ricostruzione reale dello stato limitato da registro validato, copertura esatta e replay idempotente. |
| `tests/tracking_effects_test.php:168` | `test_external_completion_retry_keeps_persisted_effects_and_events_once` | Esegue due volte l’endpoint segmenti autenticato e verifica completamento nativo, registro ed eventi non duplicati. |
| `tests/tracking_effects_test.php:218` | `test_empty_external_segment_returns_the_existing_progress` | Funzione continuità/recupero visione; vedere contratto sorgente e regressioni. |
| `tests/tracking_effects_test.php:256` | `test_personal_items_beyond_the_certified_end` | Test di regressione per i tempi del video e la copertura certificata. |
| `tests/tracking_effects_test.php:290` | `fixture` | Crea attività reale, studente iscritto e finestra esplicita del credito di riproduzione. |
| `tests/tracking_effects_test.php:319` | `segment` | Costruisce un segmento grezzo con identificatori reali della fixture e chiave richiesta stabile. |
| `tests/tracking_effects_test.php:338` | `persist` | Invoca il tracker reale con tempo deterministico e restituisce stato, esito segmento e flag replay. |
| `tests/tracking_effects_test.php:365` | `significant_events` | Conta eventi canonici di completamento/segmento Video Learning Tool escludendo eventi core estranei. |
| `tests/upgrade_contract_test.php:35` | `test_install_schema_uses_distinct_table_and_owner_field_names` | Initial-component lifecycle contract or namespaced callback. |
| `tests/upgrade_contract_test.php:57` | `test_initial_hooks_preserve_populated_data_and_other_component_settings` | Initial-component lifecycle contract or namespaced callback. |
| `tests/video_source_policy_test.php:50` | `setUp` | Verifica nativa della policy sorgenti: setUp. |
| `tests/video_source_policy_test.php:64` | `tearDown` | Verifica nativa della policy sorgenti: tearDown. |
| `tests/video_source_policy_test.php:72` | `test_missing_settings_preserve_defaults` | Verifica nativa della policy sorgenti: test_missing_settings_preserve_defaults. |
| `tests/video_source_policy_test.php:87` | `test_switches_are_independent_and_fail_closed` | Verifica nativa della policy sorgenti: test_switches_are_independent_and_fail_closed. |
| `tests/video_source_policy_test.php:103` | `test_options_preserve_existing_disabled_source` | Verifica nativa della policy sorgenti: test_options_preserve_existing_disabled_source. |
| `tests/video_source_policy_test.php:119` | `test_all_disabled_sources_have_no_creation_fallback` | Verifica nativa della policy sorgenti: test_all_disabled_sources_have_no_creation_fallback. |
| `tests/video_source_policy_test.php:133` | `test_form_rejects_disabled_and_empty_selections` | Verifica nativa della policy sorgenti: test_form_rejects_disabled_and_empty_selections. |
| `tests/video_source_policy_test.php:158` | `test_create_callback_rejects_disabled_source_before_insert` | Verifica nativa della policy sorgenti: test_create_callback_rejects_disabled_source_before_insert. |
| `tests/video_source_policy_test.php:176` | `test_update_callback_preserves_disabled_activity` | Verifica nativa della policy sorgenti: test_update_callback_preserves_disabled_activity. |
| `tests/video_source_policy_test.php:193` | `test_update_can_switch_to_an_enabled_source` | Verifica nativa della policy sorgenti: test_update_can_switch_to_an_enabled_source. |
| `tests/video_source_policy_test.php:212` | `test_context_guard_preserves_owner_deletion_access` | Verifica nativa della policy sorgenti: test_context_guard_preserves_owner_deletion_access. |
| `tests/video_source_policy_test.php:223` | `test_start_playback_is_rejected_before_state_write` | Verifica nativa della policy sorgenti: test_start_playback_is_rejected_before_state_write. |
| `tests/video_source_policy_test.php:240` | `test_stale_tab_cannot_submit_segments_after_disabling` | Verifica nativa della policy sorgenti: test_stale_tab_cannot_submit_segments_after_disabling. |
| `tests/video_source_policy_test.php:270` | `test_disabled_source_does_not_prevent_personal_erasure` | Verifica nativa della policy sorgenti: test_disabled_source_does_not_prevent_personal_erasure. |
| `tests/video_source_policy_test.php:304` | `test_uploaded_media_access_follows_policy_without_deleting_files` | Verifica nativa della policy sorgenti: test_uploaded_media_access_follows_policy_without_deleting_files. |
| `tests/video_source_policy_test.php:330` | `test_usage_counts_include_disabled_activities` | Verifica nativa della policy sorgenti: test_usage_counts_include_disabled_activities. |
| `tests/video_source_policy_test.php:341` | `test_reenable_preserves_media_identity_and_state` | Verifica nativa della policy sorgenti: test_reenable_preserves_media_identity_and_state. |
| `tests/video_source_policy_test.php:361` | `fixture` | Verifica nativa della policy sorgenti: fixture. |
| `tests/video_source_policy_test.php:384` | `assert_disabled` | Verifica nativa della policy sorgenti: assert_disabled. |
| `tests/vimeo_seek_contract_test.php:35` | `test_blocked_seek_resume_does_not_wait_for_penalty_promise` | Funzione/metodo PHP nominato `test_blocked_seek_resume_does_not_wait_for_penalty_promise`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/vimeo_seek_contract_test.php:56` | `test_blocked_seek_clears_forward_guard_after_rollback` | Funzione/metodo PHP nominato `test_blocked_seek_clears_forward_guard_after_rollback`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/vimeo_seek_contract_test.php:74` | `test_blocked_seek_resume_retries_never_reseek` | Funzione/metodo PHP nominato `test_blocked_seek_resume_retries_never_reseek`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/vimeo_seek_contract_test.php:93` | `test_transient_pause_does_not_cancel_blocked_seek_playback` | Funzione/metodo PHP nominato `test_transient_pause_does_not_cancel_blocked_seek_playback`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/vimeo_seek_contract_test.php:117` | `test_blocked_seek_resume_is_generation_scoped` | Funzione/metodo PHP nominato `test_blocked_seek_resume_is_generation_scoped`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/vimeo_seek_contract_test.php:131` | `test_seeked_fallback_uses_vimeo_playback_resolver_and_penalty` | Funzione/metodo PHP nominato `test_seeked_fallback_uses_vimeo_playback_resolver_and_penalty`; vedere DocBlock e chiamanti per il contratto corrente. |
| `tests/xmldb_relationship_contract_test.php:35` | `test_stable_foreign_keys_are_declared` | Verifica le 22 dichiarazioni esatte delle foreign key XMLDB stabili. |
| `tests/xmldb_relationship_contract_test.php:87` | `test_conditional_references_are_not_declared_as_foreign_keys` | Protegge i riferimenti Forum e reazione con sentinella zero legittima. |
| `tests/xmldb_relationship_contract_test.php:114` | `test_foreign_key_indexes_are_not_duplicated_explicitly` | Impedisce la duplicazione esplicita degli indici generati da XMLDB. |
