@section('easter')
🐰
@endsection

@section('header')

    <h1>
        Directives
        @if ($canShow ?? false)
            @yield('easter')
        @endif
    </h1> 

    

@endsection



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>

    @yield('header')
    <hr>
    @yield('body')
    <hr>

    

    {{-- @include('directives.footer') --}}

    @includeUnless($canShow ?? false, 'directives.footer')
</body>
</html>