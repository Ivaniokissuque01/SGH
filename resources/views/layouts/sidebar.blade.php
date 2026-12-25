<div class="deznav">
    <div class="deznav-scroll">

        <div class="dropdown header-bx">
            <a class="nav-link header-profile2 position-relative" href="javascript:void(0);" role="button"
                data-bs-toggle="dropdown">

                <div class="header-img position-relative">
                    <img src="{{ asset('assest/images/header-img/pic-1.jpg') }}" alt="header-img">

                    <svg class="header-circle" width="130" height="130" viewBox="0 0 130 130" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M130 65C130 100.899 100.899 130 65 130C29.1015 130 0 100.899 0 65C0 29.1015 29.1015 0 65 0C100.899 0 130 29.1015 130 65ZM4.99306 65C4.99306 98.1406 31.8594 125.007 65 125.007C98.1406 125.007 125.007 98.1406 125.007 65C125.007 31.8594 98.1406 4.99306 65 4.99306C31.8594 4.99306 4.99306 31.8594 4.99306 65Z"
                            fill="#FFD482" />
                        <path
                            d="M65 2.49653C65 1.11774 66.1182 -0.00500592 67.496 0.0479365C76.3746 0.389105 85.0984 2.54751 93.1247 6.39966C101.902 10.6123 109.621 16.7428 115.711 24.3385C121.802 31.9341 126.108 40.8008 128.312 50.284C130.516 59.7671 130.562 69.6245 128.446 79.1275C126.33 88.6305 122.106 97.5376 116.087 105.189C110.067 112.841 102.406 119.043 93.6677 123.337C84.9297 127.631 75.3391 129.907 65.6037 129.997C56.7012 130.08 47.8855 128.333 39.7012 124.875C38.4312 124.338 37.895 122.847 38.48 121.598C39.065 120.35 40.5495 119.817 41.8213 120.35C49.3273 123.493 57.4027 125.08 65.5573 125.004C74.5445 124.921 83.399 122.819 91.4655 118.855C99.5321 114.891 106.605 109.166 112.162 102.102C117.72 95.0375 121.619 86.815 123.572 78.0421C125.526 69.269 125.484 60.1694 123.449 51.4145C121.414 42.6598 117.438 34.4737 111.816 27.4617C106.193 20.4497 99.0673 14.7904 90.9643 10.9011C83.6123 7.3726 75.6256 5.38343 67.4959 5.04499C66.1182 4.98764 65 3.87543 65 2.49653Z"
                            fill="var(--primary)" />
                    </svg>

                    <div class="header-edit position-absolute">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.02526 12.5567L7.44727 16.9762L16.2481 8.17043L11.8261 3.75092L3.02526 12.5567Z"
                                fill="#fff" />
                            <path
                                d="M19.6341 3.01762L16.9827 0.366211C16.7401 0.123594 16.4227 0.00160156 16.1051 0H16.0919C15.7743 0.00160156 15.457 0.123594 15.2153 0.366211L13.4453 2.13383L17.8665 6.55262L19.6342 4.785C19.8768 4.54238 19.9988 4.22539 20.0004 3.90781V3.89461C19.9987 3.57719 19.8768 3.2602 19.6341 3.01762Z"
                                fill="#fff" />
                            <path d="M0 20L5.745 18.6738L1.3231 14.255L0 20Z" fill="#fff" />
                        </svg>
                    </div>
                </div>

                <div class="header-content">
                    <h2 class="font-w500">Alex Geovanny</h2>
                    <span class="font-w400">demo@mail.com</span>
                </div>
            </a>
        </div>

        <ul class="metismenu" id="menu">

            {{-- Painel --}}
            <li>
                <a class="has-arrow" href="javascript:void(0);" aria-expanded="false">

                    <i class="flaticon-025-dashboard"></i>
                    <span class="nav-text">Painel</span>
                </a>

                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">
                            Painel
                        </a>
                    </li>
                </ul>
            </li>


            {{-- Funcionários --}}
            <li class="{{ request()->routeIs('admin.employees.*') ? 'mm-active' : '' }}">

                <a class="has-arrow" href="javascript:void(0);"
                    aria-expanded="{{ request()->routeIs('admin.employees.*') ? 'true' : 'false' }}">

                    <i class="flaticon-381-user-7"></i>
                    <span class="nav-text">Funcionários</span>
                </a>

                <ul aria-expanded="{{ request()->routeIs('admin.employees.*') ? 'true' : 'false' }}">

                    <li class="{{ request()->routeIs('admin.employees.index') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.employees.index') }}">
                            Listar funcionários
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.employees.create') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.employees.create') }}">
                            Cadastrar funcionário
                        </a>
                    </li>

                </ul>
            </li>

            {{-- Tipos de quarto --}}
            <li class="{{ request()->routeIs('admin.room-types.*') ? 'mm-active' : '' }}">
                <a class="has-arrow" href="javascript:void(0);"
                    aria-expanded="{{ request()->routeIs('admin.room-types.*') ? 'true' : 'false' }}">

                    <i class="flaticon-381-home"></i>
                    <span class="nav-text">Tipos de quarto</span>
                </a>

                <ul aria-expanded="{{ request()->routeIs('admin.room-types.*') ? 'true' : 'false' }}">

                    <li class="{{ request()->routeIs('admin.room-types.index') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.room-types.index') }}">
                            Listar tipos
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.room-types.create') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.room-types.create') }}">
                            Cadastrar tipo
                        </a>
                    </li>

                </ul>
            </li>

        </ul>

        <div class="copyright">
            <h6>
                Painel de Gestão Hoteleira
                <span class="fs-14 font-w400">
                    © 2022 Todos os direitos reservados
                </span>
            </h6>

            <p class="fs-12 mb-4">
                Feito com <span class="heart"></span> por IvanioKissuque
            </p>
        </div>

    </div>
</div>
