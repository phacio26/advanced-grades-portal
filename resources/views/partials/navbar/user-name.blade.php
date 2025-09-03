@if(Auth::check())
    <li class="nav-item">
        {{-- This line gets the full name of the logged-in user and makes it uppercase --}}
        <span class="nav-link font-weight-bold">{{ strtoupper(Auth::user()->getFullNameAttribute()) }}</span>
    </li>
@endif