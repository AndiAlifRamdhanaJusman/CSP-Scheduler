<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light">
            <b>CSP Scheduler</b>
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- MASTER DATA -->
                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                    <a href="{{ route('courses.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Mata Kuliah</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('lecturers.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>Dosen</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('rooms.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-door-open"></i>
                        <p>Ruangan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('classes.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Kelas</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('timeslots.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-clock"></i>
                        <p>Time Slot</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('assignments.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>Assignment</p>
                    </a>
                </li>

                <!-- PENJADWALAN -->
                <li class="nav-header">PENJADWALAN</li>

                <li class="nav-item">
                    <a href="{{ route('scheduler.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Generate Jadwal</p>
                    </a>
                </li>

                <li class="nav-header">
LAPORAN
</li>

<li class="nav-item">

<a href="{{ route('reports.pdf') }}"
class="nav-link">

<i class="nav-icon fas fa-file-pdf"></i>

<p>Export PDF</p>

</a>

</li>

<li class="nav-item">

<a href="{{ route('reports.excel') }}"
class="nav-link">

<i class="nav-icon fas fa-file-excel"></i>

<p>Export Excel</p>

</a>

</li>

                <!-- Logout -->
                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-link nav-link text-left w-100" style="border:none;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </button>
                    </form>
                </li>

            </ul>

        </nav>

    </div>

</aside>
