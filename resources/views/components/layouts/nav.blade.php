<nav class="lg:h-nav bg-nav flex flex-col lg:flex-row px-5 justify-start items-center lg:space-x-2">
    <a href="{{ route('main') }}" class="btn btn-glass w-full lg:w-auto">{{ __('about') }}</a>
    <a href="/noticias" class="btn btn-glass text-header w-full lg:w-auto">{{ __('news') }}</a>

    @auth
        <a href="/projects" class="btn btn-glass w-full lg:w-auto">{{ __('projects') }}</a>
        <a href="/teachers" class="btn btn-glass w-full lg:w-auto">{{ __('teachers') }}</a>
        <a href="/students" class="btn btn-glass w-full lg:w-auto">{{ __('students') }}</a>
    @endauth
</nav>
