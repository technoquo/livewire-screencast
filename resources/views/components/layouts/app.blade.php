<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('app.css') }}">
        <title>{{ $title ?? 'Page Title' }}</title>
    </head>
    <body>
       <nav>
            <ul>
                <li><a wire:navigate href="/" @class(['current' => request()->is('/')])>Todos</a></li>
                <li><a wire:navigate href="/counter" @class(['current' => request()->is('counter')])>Counter</a></li>
                <li><a wire:navigate href="/show-posts" @class(['current' => request()->is('show-posts')])>Posts</a></li>
                <li><a wire:navigate href="/create-post" @class(['current' => request()->is('create-post')])>Create</a></li>
            </ul>
       </nav>
        {{ $slot }}
    </body>
</html>
