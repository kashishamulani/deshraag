<div class="top_nav">
    <div class="brand">Deshraag Admin Panel</div>

    <div class="user-box">
        <span><i class="fa fa-user"></i> {{ session('admin_name') }}</span>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn-logout"><i class="fa fa-sign-out"></i> Logout</button>
        </form>
    </div>
</div>