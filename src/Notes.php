<?php
namespace App;

// tag() writes properties whose names are supplied by the caller, so they cannot
// be declared; the class opts in to dynamic properties (deprecated since PHP 8.2).
#[\AllowDynamicProperties]
class Notes
{
    // Explicitly nullable parameter (implicit nullability is deprecated in PHP 8.4).
    public function title(?string $text = null)
    {
        return strtoupper(trim($text === null ? 'untitled' : $text));
    }

    // Deprecated in PHP 8.2: creation of dynamic properties.
    public function tag($name)
    {
        $this->{$name} = true;
        return $this;
    }

    // "{$var}" interpolation ("${var}" is deprecated in PHP 8.2).
    public function greet($user)
    {
        return "Hello {$user}";
    }
}
