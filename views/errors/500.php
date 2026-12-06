<?php
// $message is only filled in while app.debug is on
view('errors/message', [
    'code'    => 500,
    'heading' => 'A book slipped off the shelf',
    'text'    => 'The librarians have been told. Please try again in a moment.',
    'detail'  => $message ?? '',
]);
