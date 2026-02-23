{{-- <aside class="sidebar">
    <div class="org">
        <span class="dot">
            <i class="bi bi-browser-chrome fs-5"></i>
        </span>
        <span>Grant Thornton</span>
        <i class="bi bi-chevron-left ms-auto text-white"></i>
    </div>
    <hr>
    <a href="{{ route('admin.dashboard_overview', ['company' => auth()->user()->companySlug()]) }}" class="sidebar-link ">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('users.index', ['company' => auth()->user()->companySlug()]) }}" class="sidebar-link">
        <i class="bi bi-people-fill"></i> Users
    </a>

    {{-- @foreach (auth()->user()->companies as $company)
        <li>
            <a href="{{ route('admin.dashboard_overview', ['company' => $company->slug]) }}" class="sidebar-link">
                {{ $company->company_name }} <i class="bi bi-speedometer2"></i> Dashboard
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('users.index', ['company' => $company->slug]) }}" class="sidebar-link">
                {{ $company->company_name }} <i class="bi bi-people-fill"></i> Users

            </a>
        </li>
    @endforeach --
</aside> --}}
<aside class="sidebar">
    <div class="org">
        <span class="dot">
            <i class="bi bi-browser-chrome fs-5"></i>
        </span>
        <span>{{ auth()->user()->company_name ?? 'Company' }}</span>
        <i class="bi bi-chevron-left ms-auto text-white"></i>
    </div>

    <hr>

    @php
        $role = auth()->user()->role ?? 'user'; // e.g., superadmin, admin, proposer, l1_approver, l2_approver, management
        $companySlug = auth()->user()->companySlug() ?? null;
    @endphp

    {{-- SUPERADMIN LINKS --}}
    @if ($role === 'superadmin')
        <a href="{{ route('superadmin.dashboard_overview') }}" class="sidebar-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('company.index') }}" class="sidebar-link">
            <i class="bi bi-buildings-fill"></i> Companies
        </a>
        <a href="{{ route('admin.index') }}" class="sidebar-link">
            <i class="bi bi-people-fill"></i> Users
        </a>
    @endif

    {{-- ADMIN LINKS --}}
    @if ($role === 'admin')
        <a href="{{ route('admin.dashboard_overview', ['company' => $companySlug]) }}" class="sidebar-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('users.index', ['company' => $companySlug]) }}" class="sidebar-link">
            <i class="bi bi-people-fill"></i> Users
        </a>
    @endif

    {{-- PROPOSER / L1 APPROVER / L2 APPROVER / MANAGEMENT LINKS --}}
    @if (in_array($role, ['proposer', 'l1_approver', 'l2_approver', 'management']))

        {{-- Optional: additional links per role --}}
        @if ($role === 'proposer')
            <a href="{{ route('proposer.dashboard', ['company' => $companySlug]) }}" class="sidebar-link">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        @endif
        @if ($role === 'l1_approver')
            <a href="{{ route('l1_approver.dashboard', ['company' => $companySlug]) }}" class="sidebar-link">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        @endif
        @if ($role === 'l2_approver')
            <a href="{{ route('l2_approver.dashboard', ['company' => $companySlug]) }}" class="sidebar-link">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        @endif

        @if ($role === 'management')
            <a href="{{ route('management.dashboard', ['company' => $companySlug]) }}" class="sidebar-link">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        @endif
    @endif

</aside>
