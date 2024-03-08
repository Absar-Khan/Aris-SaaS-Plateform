<ul class="navbar-nav">
    @if (config('settings.makePureSaaS', false))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">
                <i class="ni ni-tv-2 text-primary"></i> {{ __('Dashboard') }}
            </a>
        </li>
    @endif
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">
            <i class="ni ni-tv-2 text-primary"></i> {{ __('Dashboard') }}
        </a>
    </li>
    {{-- @if (!config('app.issd'))
        <li class="nav-item">
            <a class="nav-link" href="/live">
                <i class="ni ni-basket text-success"></i> {{ __('Live Orders') }}<div class="blob red"></div>
            </a>
        </li>
    @endif --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('live-stock.index') }}">
            <i class="fa fa-users text-info"></i> {{ __('Livestock') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('livestock-purchase.index') }}">
            <i class="fas fa-shopping-cart text-blue"></i> {{ __('Purchase') }}
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-system" data-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="navbar-maps">
            <i class="fa fa-home text-orange"></i>
            <span class="nav-link-text">Shed</span>
        </a>
        <div class="collapse" id="navbar-system">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shed.index') }}">
                        <i class="fa fa-arrow-right"></i> Shed List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shed.assign.index') }}">
                        <i class="fa fa-arrow-right"></i> Assign to Shed
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shed.death.index') }}">
                        <i class="fa fa-arrow-right"></i> Death List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shed.transfer.index') }}">
                        <i class="fa fa-arrow-right"></i> Transfer Shed
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#vaccine-system" data-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="vaccine-maps">
            <i class="fa fa-medkit text-red"></i>
            <span class="nav-link-text">Vaccine</span>
        </a>
        <div class="collapse" id="vaccine-system">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vaccine.index') }}">
                        <i class="fa fa-arrow-right"></i> Vaccine List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vaccine.schedule.index') }}">
                        <i class="fa fa-arrow-right"></i> Vaccination Schedule
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vaccine.purchase.index') }}">
                        <i class="fa fa-arrow-right"></i> Vaccine Purchase
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vaccine.routing.index') }}">
                        <i class="fa fa-arrow-right"></i> Routing
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-food" data-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="navbar-maps">
            <i class="fas fa-utensils text-info"></i>
            <span class="nav-link-text">Food History</span>
        </a>
        <div class="collapse" id="navbar-food">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('food.index') }}">
                        <i class="fa fa-arrow-right"></i> Food List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('stock.index') }}">
                        <i class="fa fa-arrow-right"></i> Food Stock List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('stock.list') }}">
                        <i class="fa fa-arrow-right"></i> Food Purchase List
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-production" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="fa fa-shopping-cart text-blue"></i>
            <span class="nav-link-text">Production</span>
        </a>
        <div class="collapse" id="navbar-production">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('productionlist.alllist') }}">
                        <i class="fa fa-arrow-right"></i>Production List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('production.index') }}">
                        <i class="fa fa-arrow-right"></i>Production Category
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reproduction.index') }}">
                        <i class="fa fa-arrow-right"></i>Reproduction List
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-sale" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="fas fa-tags text-red"></i>
            <span class="nav-link-text">Sales</span>
        </a>
        <div class="collapse" id="navbar-sale">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('sale.index') }}">
                        <i class="fa fa-arrow-right"></i>Livestock Sales List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('productionlist.assignlist') }}">
                        <i class="fa fa-arrow-right"></i>Product Sales List
                    </a>
                </li>
            </ul>
        </div>
    </li>

    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-payment" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="fas fa-credit-card text-green"></i>
            <span class="nav-link-text">Payments</span>
        </a>
        <div class="collapse" id="navbar-payment">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('payment.supplier.create') }}">
                        <i class="fa fa-arrow-right"></i> Supplier
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('payment.client.create') }}">
                        <i class="fa fa-arrow-right"></i> Client
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.index.show') }}">
                        <i class="fa fa-arrow-right"></i> Staff
                    </a>
                </li>
            </ul>
        </div>
    </li> --}}

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-expense" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="fas fa-money-bill-wave text-red"></i>
            <span class="nav-link-text">Expense</span>
        </a>
        <div class="collapse" id="navbar-expense">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('expense.allexpenselist') }}">
                        <i class="fa fa-arrow-right"></i> Expenses List
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('expense.index') }}">
                        <i class="fa fa-arrow-right"></i> Category
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-report" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="fas fa-chart-bar text-info"></i>
            <span class="nav-link-text">Report</span>
        </a>
        <div class="collapse" id="navbar-report">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('report.index') }}">
                        <i class="fa fa-arrow-right"></i> Staff
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('report.client') }}">
                        <i class="fa fa-arrow-right"></i> Client
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.supplier')}}">
                        <i class="fa fa-arrow-right"></i> Supplier
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.purchase')}}">
                        <i class="fa fa-arrow-right"></i> Purchase
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.sale')}}">
                        <i class="fa fa-arrow-right"></i> Sale
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.death')}}">
                        <i class="fa fa-arrow-right"></i> Death
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.vaccine')}}">
                        <i class="fa fa-arrow-right"></i> Vaccine
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.food')}}">
                        <i class="fa fa-arrow-right"></i> Food
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.production')}}">
                        <i class="fa fa-arrow-right"></i> Production
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route('report.expense')}}">
                        <i class="fa fa-arrow-right"></i> Other Expense
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('supplier.index') }}">
            <i class="fa fa-users text-blue" aria-hidden="true"></i> {{ __('Supplier') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('client.index') }}">
            <i class="fa fa-users text-orange" aria-hidden="true"></i> {{ __('Client') }}
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('staff.index') }}">
            <i class="fas fa-users text-green" aria-hidden="true"></i> {{ __('Staff') }}
        </a>
    </li>


    <li class="nav-item">
        <a class="nav-link collapsed" href="#navbar-setting" data-toggle="collapse" role="button"
            aria-expanded="false" aria-controls="navbar-maps">
            <i class="ni ni-settings text-red"></i>
            <span class="nav-link-text">Setting</span>
        </a>
        <div class="collapse" id="navbar-setting">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('setting.create')}}">
                        <i class="fa fa-arrow-right"></i> Setting
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('setting.unit.create') }}">
                        <i class="fa fa-arrow-right"></i> Unit Setup
                    </a>
                </li>
                <!--<li class="nav-item">-->
                <!--    <a class="nav-link" href="{{ route('setting.language.create') }}">-->
                <!--        <i class="fa fa-arrow-right"></i> Language-->
                <!--    </a>-->
                <!--</li>-->
                <!--<li class="nav-item">-->
                <!--    <a class="nav-link" href="{{ route('setting.backup.create') }}">-->
                <!--        <i class="fa fa-arrow-right"></i> Backups-->
                <!--    </a>-->
                <!--</li>-->
            </ul>
        </div>
    </li>



    {{-- @if (!config('app.issd'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('orders.index') }}">
                <i class="ni ni-basket text-orange"></i> {{ __('Orders') }}
            </a>
        </li>
    @endif --}}

    {{-- <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.restaurants.edit', auth()->user()->restorant->id) }}">
            <i class="ni ni-shop text-info"></i> {{ __('Restaurant') }}
        </a>
    </li> --}}

    {{-- @if (!config('app.issd') && !config('settings.makePureSaaS', false))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('items.index') }}">
                <i class="ni ni-collection text-pink"></i> {{ __('Menu') }}
            </a>
        </li>
    @endif
    @if (config('app.isft'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('clients.index') }}">
                <i class="ni ni-single-02 text-blue"></i> {{ __('Clients') }}
            </a>
        </li>
    @endif --}}


    {{-- @if (!config('settings.makePureSaaS', false))
        @if (config('app.isqrsaas') && (!config('settings.qrsaas_disable_odering') || config('settings.enable_guest_log')))
            @if (!config('settings.is_whatsapp_ordering_mode') || in_array('poscloud', config('global.modules', [])) || in_array('deliveryqr', config('global.modules', [])))
                @if (!config('app.isag') && !config('app.issd'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.restaurant.tables.index') }}">
                            <i class="ni ni-ungroup text-red"></i> {{ __('Tables') }}
                        </a>
                    </li>
                @endif
            @endif
        @elseif (config('app.isft') && in_array('poscloud', config('global.modules', [])))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.restaurant.tables.index') }}">
                    <i class="ni ni-ungroup text-red"></i> {{ __('Tables') }}
                </a>
            </li>
        @endif
    @endif --}}


    <!-- Exrta menus -->
    {{-- @foreach (auth()->user()->getExtraMenus() as $menu)
        @if (isset($menu['isGroup']) && $menu['isGroup'])
            <a class="nav-link" href="#navbar-{{ $menu['id'] }}" data-toggle="collapse" role="button"
                aria-expanded="false" aria-controls="navbar-{{ $menu['id'] }}">
                <i class="ni ni-single-copy-04 text-primary"></i>
                <span class="nav-link-text">{{ __($menu['name']) }}</span>
            </a>
            <div class="collapse" id="navbar-{{ $menu['id'] }}">
                <ul class="nav nav-sm flex-column">
                    @foreach ($menu['menus'] as $submenu)
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route($submenu['route'], isset($submenu['params']) ? $submenu['params'] : []) }}">
                                <i class="{{ $submenu['icon'] }}"></i> {{ __($submenu['name']) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <li class="nav-item">
                <a class="nav-link"
                    href="{{ route($menu['route'], isset($menu['params']) ? $menu['params'] : []) }}">
                    <i class="{{ $menu['icon'] }}"></i> {{ __($menu['name']) }}
                </a>
            </li>
        @endif
    @endforeach --}}


    {{-- @if (config('app.isqrexact') && !config('settings.makePureSaaS', false))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('qr') }}">
                <i class="ni ni-mobile-button text-red"></i> {{ __('QR Builder') }}
            </a>
        </li>
        @if (config('settings.enable_guest_log'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.restaurant.visits.index') }}">
                    <i class="ni ni-calendar-grid-58 text-blue"></i> {{ __('Customers log') }}
                </a>
            </li>
        @endif
    @endif

    @if (config('settings.is_agris_mode') || config('settings.is_whatsapp_ordering_mode') || in_array('poscloud', config('global.modules', [])))
        @if (!in_array('deliveryqr', config('global.modules', [])))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.restaurant.simpledelivery.index') }}">
                    <i class="ni ni-pin-3 text-blue"></i> {{ __('Delivery areas') }}
                </a>
            </li>
        @endif
    @endif --}}

    {{-- @if (config('settings.enable_pricing'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('plans.current') }}">
                <i class="ni ni-credit-card text-orange"></i> {{ __('Plan') }}
            </a>
        </li>
    @endif

    @if (config('app.ordering') && config('settings.enable_finances_owner'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('finances.owner') }}">
                <i class="ni ni-money-coins text-blue"></i> {{ __('Finances') }}
            </a>
        </li>
    @endif
    @if (!config('settings.is_pos_cloud_mode') && !config('app.issd'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('share.menu') }}">
                <i class="ni ni-send text-green"></i> {{ __('Share') }}
            </a>
        </li>
    @endif --}}


</ul>
{{-- @if (config('vendorlinks.enable', false))
    <hr class="my-3">
    <h6 class="navbar-heading p-0 text-muted">
        <span class="docs-normal">{{ __(config('vendorlinks.name', '')) }}</span>
    </h6>
    <ul class="navbar-nav mb-md-3">
        @if (strlen(config('vendorlinks.link1link', '')) > 4)
            <li class="nav-item">
                <a class="nav-link" href="{{ config('vendorlinks.link1link', '') }}" target="_blank">
                    <span class="nav-link-text">{{ __(config('vendorlinks.link1name', '')) }}</span>
                </a>
            </li>
        @endif

        @if (strlen(config('vendorlinks.link2link', '')) > 4)
            <li class="nav-item">
                <a class="nav-link" href="{{ config('vendorlinks.link2link', '') }}" target="_blank">
                    <span class="nav-link-text">{{ __(config('vendorlinks.link2name', '')) }}</span>
                </a>
            </li>
        @endif

        @if (strlen(config('vendorlinks.link3link', '')) > 4)
            <li class="nav-item">
                <a class="nav-link" href="{{ config('vendorlinks.link3link', '') }}" target="_blank">
                    <span class="nav-link-text">{{ __(config('vendorlinks.link3name', '')) }}</span>
                </a>
            </li>
        @endif

    </ul>
@endif --}}
