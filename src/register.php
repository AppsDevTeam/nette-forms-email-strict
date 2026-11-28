<?php

declare(strict_types=1);

// addEmailStrict() is registered by installing the package (composer autoload "files"), so that
// no project has to call it in its bootstrap. Calling it again is harmless.
ADT\EmailStrictInput::register();
