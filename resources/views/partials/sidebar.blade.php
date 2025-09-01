<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all ">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="#" class="navbar-brand">
           
            <div class="logo-main">
                <div class="logo-normal">
                  <img src="{{ asset('assets/images/RCH_Logo.png')}}" alt="" width="150px" height="60px">
                </div>
                <div class="logo-mini">
                    <svg class=" icon-30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="-0.757324" y="19.2427" width="28" height="4" rx="2" transform="rotate(-45 -0.757324 19.2427)" fill="currentColor"/>
                        <rect x="7.72803" y="27.728" width="28" height="4" rx="2" transform="rotate(-45 7.72803 27.728)" fill="currentColor"/>
                        <rect x="10.5366" y="16.3945" width="16" height="4" rx="2" transform="rotate(45 10.5366 16.3945)" fill="currentColor"/>
                        <rect x="10.5562" y="-0.556152" width="28" height="4" rx="2" transform="rotate(45 10.5562 -0.556152)" fill="currentColor"/>
                    </svg>
                </div>
            </div>
           
        </a>
        {{-- <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div> --}}
    </div>
    @php
        $user = auth()->user();
        $role = $user->role ?? null;
    @endphp

     <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
        @if ($role === 'admin')
            @include('partials.sidebar.admin')
        @elseif ($role === 'doctor')
            @include('partials.sidebar.doctor')
        @elseif ($role === 'PRO')
            @include('partials.sidebar.pro')
        @elseif ($role === 'receptionist')
            @include('partials.sidebar.receptionist')
        @elseif ($role === 'accountant')
            @include('partials.sidebar.accountaint')
        @else
            <p class="p-3 text-danger">No menu available for your role: {{ $role }}</p>
        @endif
	</div>  
   </div>
    <div class="sidebar-footer"></div>
</aside>   
