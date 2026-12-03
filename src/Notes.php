<?php
namespace App;

// Tag names are caller-supplied and read back as public properties, so the
// class opts in to dynamic properties explicitly (deprecated otherwise since PHP 8.2).
#[\AllowDynamicProperties]
class Notes
{
    // Explicitly nullable parameter type (implicit nullability deprecated in PHP 8.4).
    public function title(?string $text = null)
    {
        return strtoupper(trim($text === null ? 'untitled' : $text));
    }

    // Creates a dynamic property named by the caller (allowed via the class attribute).
    public function tag($name)
    {
        $this->{$name} = true;
        return $this;
    }

    // "{$var}" interpolation ("${var}" was deprecated in PHP 8.2).
    public function greet($user)
    {
        return "Hello {$user}";
    }
}
