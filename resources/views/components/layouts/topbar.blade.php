    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page" id="pageName">Dashboard</li>
          </ol>
          <h6 class="font-weight-bolder mb-0" ></h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group">
              <span class="input-group-text text-body"><i class="fas fa-search" aria-hidden="true"></i></span>
              <input type="text" class="form-control" placeholder="Type here...">
            </div>
          </div>
          <ul class="navbar-nav justify-content-end">
            <!-- User Profile Dropdown -->
            <li class="nav-item dropdown pe-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-2 bg-gradient-primary rounded-circle d-flex justify-content-center align-items-center">
                    <span class="text-white text-xs">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
                  </div>
                  <span class="d-sm-inline d-none font-weight-bold">{{ auth()->user()->name ?? 'User' }}</span>
                  <i class="fa fa-caret-down ms-1"></i>
                </div>
              </a>
              <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="userDropdown">
                <li>
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="my-auto">
                        <i class="fa fa-user me-3 text-primary"></i>
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">Profile</h6>
                      </div>
                    </div>
                  </a>
                </li>
                <li>
                  <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <a class="dropdown-item border-radius-md" href="javascript:;" onclick="document.getElementById('logout-form').submit();">
                      <div class="d-flex py-1">
                        <div class="my-auto">
                          <i class="fa fa-sign-out-alt me-3 text-danger"></i>
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="text-sm font-weight-normal mb-1 text-danger">Logout</h6>
                        </div>
                      </div>
                    </a>
                  </form>
                </li>
              </ul>
            </li>
            <!-- Mobile Toggle Button -->
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>