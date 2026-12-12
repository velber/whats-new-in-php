<?php

/**
 * Stream Error Handling.
 *
 * Stream operations can now be configured to throw a StreamException or to fail silently instead of emitting warnings.
 * Errors are reported as structured StreamError objects with a StreamErrorCode enum case, the wrapper name,
 * and the affected path or URL, and can also be retrieved later with stream_last_errors() or passed to a custom error handler.
 *
 * Для функції file_get_contents(), тепер можна використовувати трішки більше параметрів,
 * передавати режим обробки помилок, є три режими - Exception, Silent, Error
 */
echo '<hr><h2>Stream Error Handling</h2>';

// php 8.5
$config = @file_get_contents('/etc/app/config.json');
if ($config === false) {
    // Only an unstructured message string is available
    $error = error_get_last();
    // $error - array(4) {...
    var_dump($error['message']); // string(69) "file_get_contents(): Failed to open stream: No such file or directory"
}

// php 8.6
// three modes, Exception, Silent, Error
// Exception mode - throw an exception
$context = stream_context_create([
    'stream' => [
        'error_mode' => StreamErrorMode::Exception,
    ],
]);

try {
    $config = file_get_contents(
        '/etc/app/config.json',
        context: $context,
    );
} catch (StreamException $e) {
    foreach ($e->getErrors() as $error) {
        // $error->code is a StreamErrorCode enum case
        var_dump($error);
    }
}

// silent mode - just returns false, no error and no warning and no exception
$context = stream_context_create([
    'stream' => [
        'error_mode' => StreamErrorMode::Silent,
    ],
]);
$config = file_get_contents(
    '/etc/app/config.json',
    context: $context,
);
var_dump($config); // bool(false)

// error mode - displays Warning Error in any case with try/catch and without
$context = stream_context_create([
    'stream' => [
        'error_mode' => StreamErrorMode::Error,
    ],
]);

try {
    $config = file_get_contents(
        '/etc/app/config.json',
        context: $context,
    );
} catch (Throwable $e) {
    var_dump($e);
}
// Displays Warning Error in any case with try/catch and without
// Warning:  file_get_contents(): Failed to open stream: No such file or directory in
var_dump($config); // bool(false)


var_dump(StreamErrorCode::BindFailed); // enum(StreamErrorCode::BindFailed)
$a = new StreamError();
// var_dump($a); // object(StreamError)#8 (0) { ["code"]=> uninitialized(StreamErrorCode)...
// it can be initialized via Reflection
// $a->message = 'ss'; // Fatal error:  Uncaught Error: Cannot modify protected(set) readonly property StreamError::$message from global scope in
// var_dump($a->message); // Fatal error:  Uncaught Error: Typed property StreamError::$message must not be accessed before initialization in
