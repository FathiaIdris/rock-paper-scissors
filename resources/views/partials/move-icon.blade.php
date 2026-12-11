@switch($move)
    @case('rock')
        <svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
            <path d="M21 27V19.5C21 17.567 22.567 16 24.5 16C26.433 16 28 17.567 28 19.5V25M28 24V16.5C28 14.567 29.567 13 31.5 13C33.433 13 35 14.567 35 16.5V24M35 24V18.5C35 16.567 36.567 15 38.5 15C40.433 15 42 16.567 42 18.5V26M42 26V22.5C42 20.567 43.567 19 45.5 19C47.433 19 49 20.567 49 22.5V35.5C49 44.613 41.613 52 32.5 52H29.5C22.044 52 16 45.956 16 38.5V30.5C16 28.567 17.567 27 19.5 27H24.5C26.433 27 28 28.567 28 30.5V34" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('paper')
        <svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
            <path d="M18 33V20.5C18 18.843 19.343 17.5 21 17.5C22.657 17.5 24 18.843 24 20.5V31M24 31V14.5C24 12.843 25.343 11.5 27 11.5C28.657 11.5 30 12.843 30 14.5V30M30 30V13.5C30 11.843 31.343 10.5 33 10.5C34.657 10.5 36 11.843 36 13.5V30M36 30V17.5C36 15.843 37.343 14.5 39 14.5C40.657 14.5 42 15.843 42 17.5V34.5L45.2 31.3C46.5 30 48.6 30 49.9 31.3C51.1 32.5 51.2 34.5 50 35.8L41.6 46.5C39.2 49.9 35.3 52 31.1 52H29C22.925 52 18 47.075 18 41V33Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @case('scissors')
        <svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
            <circle cx="20" cy="45" r="7" stroke="currentColor" stroke-width="3"/>
            <circle cx="44" cy="45" r="7" stroke="currentColor" stroke-width="3"/>
            <path d="M24.8 39.8L43 14M39.2 39.8L21 14" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break
    @default
        <svg viewBox="0 0 64 64" fill="none" class="h-full w-full" aria-hidden="true">
            <circle cx="32" cy="32" r="18" stroke="currentColor" stroke-width="2.5" stroke-dasharray="5 5"/>
            <path d="M27.5 26.5C27.5 24.015 29.515 22 32 22C34.485 22 36.5 24.015 36.5 26.5C36.5 28.5 35.2 29.7 33.4 30.7C32.4 31.3 32 32 32 33.5M32 40H32.02" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
        </svg>
@endswitch
