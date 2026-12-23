<?php

namespace Nexmail;

/** @internal */
class Path
{
    /** One piece of a URL path, escaped so that an ID holding "/" or "?" stays one piece. */
    public static function segment(string $id): string
    {
        // Dots alone mean "this folder" and "the one above", even escaped once.
        return $id === '.' || $id === '..' ? str_replace('.', '%252E', $id) : rawurlencode($id);
    }
}
