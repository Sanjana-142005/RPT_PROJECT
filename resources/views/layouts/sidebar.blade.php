{{-- <aside class="sidebar">
    <div class="org">
        <span class="dot">
            <i class="bi bi-browser-chrome fs-5"></i>
        </span>
        <span>Grant Thornton</span>
        <i class="bi bi-chevron-left ms-auto text-white"></i>
    </div>

    <hr>

    <a href="{{ route('superadmin.dashboard_overview') }}" class="sidebar-link ">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('company.index') }}" class="sidebar-link">
        <i class="bi bi-buildings-fill"></i> Companies
    </a>

    <a href="{{ route('admin.index') }}" class="sidebar-link">
        <i class="bi bi-people-fill"></i> Users
    </a>
</aside> --}}


<aside class="sidebar" id="sidebar">
    <!-- Organization / Brand -->
    <div class="org">
        <span class="dot">
            <i class="bi bi-browser-chrome fs-5"></i>
        </span>
        <span class="org-text">Grant Thornton</span>
        <i class="bi bi-chevron-left ms-auto toggle-btn" id="toggleSidebar"></i>
    </div>

    <hr>

    @php
        $role = auth()->user()->role ?? 'user';
        $companySlug = auth()->user()->companySlug() ?? null;
    @endphp

    {{-- SUPERADMIN LINKS --}}
    @if ($role === 'superadmin')
        <a href="{{ route('superadmin.dashboard_overview') }}" class="sidebar-link">
            <i class="bi bi-speedometer2"></i> <span class="link-text">Dashboard</span>
        </a>
        <a href="{{ route('company.index') }}" class="sidebar-link">
            <i class="bi bi-buildings-fill"></i> <span class="link-text">Companies</span>
        </a>
        <a href="{{ route('admin.index') }}" class="sidebar-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            <span class="link-text">Users</span>
        </a>
    @endif

    {{-- ADMIN LINKS --}}
    @if ($role === 'admin')
        <a href="{{ route('admin.dashboard_overview', ['company' => $companySlug]) }}" class="sidebar-link">
            <i class="bi bi-speedometer2"></i> <span class="link-text">Dashboard</span>
        </a>
        <a href="{{ route('users.index', ['company' => $companySlug]) }}" class="sidebar-link">
            <i class="bi bi-people-fill"></i> <span class="link-text">Users</span>
        </a>
    @endif

    {{-- OTHER ROLES --}}
    @if (in_array($role, ['proposer', 'l1_approver', 'l2_approver', 'management']))
        @php
            $dashboardRoute = [
                'proposer' => 'proposer.dashboard',
                'l1_approver' => 'l1_approver.dashboard',
                'l2_approver' => 'l2_approver.dashboard',
                'management' => 'management.dashboard',
            ][$role];
        @endphp
        <a href="{{ route($dashboardRoute, ['company' => $companySlug]) }}" class="sidebar-link">
            <i class="bi bi-speedometer2"></i> <span class="link-text">Dashboard</span>
        </a>
    @endif

</aside>
@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');
            const layout = document.querySelector('.app-layout');

            // Load previous state
            if (localStorage.getItem('sidebarCollapsed') === 'true') {
                sidebar.classList.add('collapsed');
                layout.classList.add('sidebar-collapsed');
            }

            // Toggle sidebar
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                layout.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            });
        });
    </script>
@endpush
