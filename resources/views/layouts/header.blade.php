<div class="topbar d-flex justify-content-between align-items-center p-2 border-bottom">
    <div class="logo fw-bold fs-4">RPTGx</div>

    <div class="d-flex align-items-center position-relative">
        <!-- Notification Icon -->
        <div class="notification me-3 position-relative bg-white">
            <i class="bi bi-bell-fill px-1"></i>
        </div>

        <!-- Profile / Avatar -->
        <div class="user-profile position-relative">
            <span class="me-2">{{ Auth::user()->role }}</span>
            <span class="avatar-icon" id="avatarToggle" style="cursor:pointer;">
                <i class="bi bi-person-circle fs-4"></i>
            </span>

            <!-- Profile Modal Box -->
            <div class="profile-modal position-absolute end-0 mt-2 p-3 bg-white border rounded shadow"
                style="display:none; min-width:220px; z-index:1000;">
                <p class="mb-2 text-muted fw-bolder">{{ Auth::user()->name }}</p>
                <p class="mb-2 text-muted fw-bolder">{{ Auth::user()->role }}</p>
                <p class="mb-2 text-muted fw-bolder">{{ Auth::user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}" class="d-flex justify-content-center">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-md">Logout</button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Profile Modal Toggle Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const avatar = document.getElementById('avatarToggle');
        const modal = avatar.nextElementSibling;

        // Toggle profile modal
        avatar.addEventListener('click', function(e) {
            e.stopPropagation();
            modal.style.display = modal.style.display === 'block' ? 'none' : 'block';
        });

        // Close modal when clicking outside
        document.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    });
</script>
