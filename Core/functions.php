<?php

use Core\Response;
use Core\Session;

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function urlIs($value)
{
    return $_SERVER['REQUEST_URI'] === $value;
}

function abort($code = 404)
{
    http_response_code($code);

    require base_path("views/{$code}.php");

    die();
}

function authorize($condition, $status = Response::FORBIDDEN)
{
    if (! $condition) {
        abort($status);
    }

    return true;
}

function base_path($path)
{
    return BASE_PATH . $path;
}

function view($path, $attributes = [])
{
    extract($attributes);

    require base_path('views/' . $path);
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
    if (! Session::get('_csrf')) {
        Session::put('_csrf', bin2hex(random_bytes(32)));
    }

    return Session::get('_csrf');
}

function csrf_field()
{
    $token = csrf_token();
    return '<input type="hidden" name="_csrf" value="' . e($token) . '">';
}

function verify_csrf()
{
    $token = $_POST['_csrf'] ?? '';
    $sessionToken = Session::get('_csrf');

    if (! $sessionToken || ! hash_equals($sessionToken, $token)) {
        abort(Response::FORBIDDEN);
    }
}

function require_valid_post_id($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT);

    if (! $id || $id < 1) {
        abort(Response::NOT_FOUND);
    }

    return $id;
}

function require_auth()
{
    if (! Session::has('user')) {
        abort(Response::FORBIDDEN);
    }

    return Session::get('user');
}

function current_user_id()
{
    return Session::get('user')['id'] ?? null;
}

function redirect($path)
{
    header("location: {$path}");
    exit();
}

function old($key, $default = '')
{
    return Core\Session::get('old')[$key] ?? $default;
}
