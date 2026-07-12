<!DOCTYPE html>
<html lang="{{ $currentLang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $t['waiter'] }} - {{ $t['staff_app'] }}</title>
    
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            margin: 0;
            padding: 0;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .app-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-bottom: 1px solid #334155;
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .table-btn {
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            padding: 15px 10px;
            border: none;
            color: white;
            transition: all 0.2s;
        }
        .table-btn.vacant {
            background-color: #334155;
            border: 1px solid #475569;
        }
        .table-btn.occupied {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .table-btn.selected {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.5);
        }
        .category-tab {
            background-color: #1e293b;
            color: #94a3b8;
            border: 1px solid #334155;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            display: inline-block;
            margin-right: 8px;
            transition: all 0.2s;
        }
        .category-tab.active {
            background-color: #f59e0b;
            color: #0f172a;
            border-color: #f59e0b;
        }
        .menu-item-row {
            background-color: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #334155;
            background-color: #0f172a;
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qty-btn:active {
            background-color: #1e293b;
        }
        /* Cart Bar */
        .cart-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #1e293b;
            border-top: 1px solid #334155;
            padding: 15px 20px;
            z-index: 99;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.3);
            display: none;
        }
        .drawer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #1e293b;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            border-top: 1px solid #334155;
            z-index: 1050;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 85vh;
            overflow-y: auto;
            padding: 25px 20px;
        }
        .drawer.open {
            transform: translateY(0);
        }
        .drawer-backdrop {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1040;
            display: none;
        }
        .kot-card {
            background-color: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

    <div class="app-header d-flex justify-content-between align-items-center">
        <a href="{{ route('owner.pwa.dashboard') }}" class="text-white fs-3 text-decoration-none">
            <i class="las la-arrow-left"></i>
        </a>
        <span class="fs-4 fw-bold">{{ $t['waiter'] }}</span>
        <span style="width: 30px;"></span>
    </div>

    <!-- Section Navigation tabs -->
    <div class="container-fluid py-3">
        <ul class="nav nav-pills nav-justified bg-dark p-1 rounded-3 mb-3">
            <li class="nav-item">
                <button class="nav-link active text-white" id="tabNewOrder" onclick="switchSection('newOrder')">{{ $t['place_order'] }}</button>
            </li>
            <li class="nav-item">
                <button class="nav-link text-white" id="tabKotList" onclick="switchSection('kotList')">{{ $t['kot'] }}</button>
            </li>
        </ul>

        <!-- NEW ORDER SECTION -->
        <div id="sectionNewOrder">
            <!-- Table Selection -->
            <h5 class="fw-bold mb-3"><i class="las la-chair text-warning"></i> 1. {{ $t['select_table'] }}</h5>
            <div class="row g-2 mb-4" id="tablesContainer">
                @foreach($tables as $table)
                    <div class="col-3 col-sm-2">
                        <button class="table-btn w-100 {{ $table->is_occupied ? 'occupied' : 'vacant' }}" 
                                id="table-btn-{{ $table->id }}"
                                onclick="selectTable({{ $table->id }}, '{{ $table->name }}')">
                            {{ $table->name }}
                        </button>
                    </div>
                @endforeach
            </div>

            <!-- Order Type -->
            <h5 class="fw-bold mb-3"><i class="las la-concierge-bell text-warning"></i> 2. Order Type</h5>
            <div class="d-flex gap-2 mb-4">
                <button class="btn btn-outline-warning w-50 active" id="btnTypeFnb" onclick="setOrderType('fnb')">
                    <i class="las la-hamburger"></i> {{ $t['fnb'] }}
                </button>
                <button class="btn btn-outline-warning w-50" id="btnTypeBar" onclick="setOrderType('bar')">
                    <i class="las la-glass-martini"></i> {{ $t['bar'] }}
                </button>
            </div>

            <!-- Categories and Items -->
            <h5 class="fw-bold mb-3"><i class="las la-utensils text-warning"></i> 3. {{ $t['items'] }}</h5>
            
            <!-- Category Horizontal scroll -->
            <div class="d-flex overflow-auto pb-3 mb-2" style="scrollbar-width: none;">
                <button class="category-tab active" id="cat-tab-0" onclick="filterCategory(0)">All</button>
                @foreach($categories as $cat)
                    <button class="category-tab" id="cat-tab-{{ $cat->id }}" onclick="filterCategory({{ $cat->id }})">{{ $cat->name }}</button>
                @endforeach
            </div>

            <!-- Items List -->
            <div id="itemsContainer" class="pb-5 mb-5">
                <!-- Items loaded dynamically -->
            </div>
        </div>

        <!-- KOT LIST SECTION -->
        <div id="sectionKotList" style="display: none;">
            <h5 class="fw-bold mb-3"><i class="las la-receipt text-warning"></i> Active Kitchen Tickets</h5>
            
            <h6 class="text-warning mt-4 fw-bold">Food & Beverage Orders</h6>
            @forelse($orders as $o)
                <div class="kot-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-white">#{{ $o->order_number }} (Table: {{ $o->table->name ?? 'Dine' }})</span>
                        <span class="badge bg-{{ $o->status == 'served' ? 'success' : 'warning' }}">{{ $o->status }}</span>
                    </div>
                    <div class="small text-muted mb-2">
                        @foreach($o->items as $i)
                            {{ $i->item->name ?? 'Item' }} (x{{ $i->qty }}), 
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-warning">{{ showAmount($o->grand_total) }}</span>
                        @if($o->status !== 'served')
                            <button class="btn btn-sm btn-success px-3 py-1" onclick="serveOrder({{ $o->id }}, 'fnb')">
                                <i class="las la-check-circle"></i> {{ $t['served'] }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-4">No active restaurant orders.</p>
            @endforelse

            <h6 class="text-warning mt-4 fw-bold">Bar / Liquor Orders</h6>
            @forelse($barOrders as $bo)
                <div class="kot-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-white">#{{ $bo->order_number }} (Table: {{ $bo->table_no ?? 'Dine' }})</span>
                        <span class="badge bg-{{ $bo->status == 'served' ? 'success' : 'warning' }}">{{ $bo->status }}</span>
                    </div>
                    <div class="small text-muted mb-2">
                        @foreach($bo->items as $i)
                            {{ $i->name ?? 'Item' }} (x{{ $i->qty }}), 
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-warning">{{ showAmount($bo->total_amount) }}</span>
                        @if($bo->status !== 'served')
                            <button class="btn btn-sm btn-success px-3 py-1" onclick="serveOrder({{ $bo->id }}, 'bar')">
                                <i class="las la-check-circle"></i> {{ $t['served'] }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-4">No active bar orders.</p>
            @endforelse
        </div>
    </div>

    <!-- Sticky Cart Bar -->
    <div class="cart-bar d-flex justify-content-between align-items-center" id="cartBar">
        <div>
            <span class="text-muted small">Cart: </span>
            <span class="fw-bold fs-5 text-white" id="cartSummary">0 Items</span>
        </div>
        <button class="btn btn-warning px-4 py-2 fw-bold" onclick="openCartDrawer()">
            {{ $t['view_cart'] }} <i class="las la-shopping-basket"></i>
        </button>
    </div>

    <!-- Drawer Backdrop -->
    <div class="drawer-backdrop" id="drawerBackdrop" onclick="closeCartDrawer()"></div>

    <!-- Cart Drawer -->
    <div class="drawer" id="cartDrawer">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0">{{ $t['cart'] }}</h3>
            <button class="btn btn-sm btn-outline-secondary px-3" onclick="closeCartDrawer()">{{ $t['close'] }}</button>
        </div>

        <div id="cartItemsList" class="mb-4">
            <!-- Loaded from JS -->
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 py-3 border-top border-bottom border-secondary">
            <span class="fs-5 text-white fw-bold">{{ $t['total'] }}:</span>
            <span class="fs-4 text-warning fw-bold" id="cartTotal">₹0.00</span>
        </div>

        <button class="btn btn-warning w-100 py-3 fw-bold fs-5 rounded-3 shadow-lg" onclick="submitOrder()">
            <i class="las la-paper-plane"></i> {{ $t['submit_order'] }} (Send KOT)
        </button>
    </div>

    <script>
        let selectedTableId = null;
        let selectedOrderType = 'fnb';
        let cart = [];
        let menuItems = [];

        // Load items initially
        filterCategory(0);

        function switchSection(section) {
            if (section === 'newOrder') {
                document.getElementById('sectionNewOrder').style.display = 'block';
                document.getElementById('sectionKotList').style.display = 'none';
                document.getElementById('tabNewOrder').classList.add('active');
                document.getElementById('tabKotList').classList.remove('active');
            } else {
                document.getElementById('sectionNewOrder').style.display = 'none';
                document.getElementById('sectionKotList').style.display = 'block';
                document.getElementById('tabNewOrder').classList.remove('active');
                document.getElementById('tabKotList').classList.add('active');
            }
        }

        function selectTable(tableId, tableName) {
            selectedTableId = tableId;
            document.querySelectorAll('.table-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            document.getElementById(`table-btn-${tableId}`).classList.add('selected');
            updateCartSummary();
        }

        function setOrderType(type) {
            selectedOrderType = type;
            document.getElementById('btnTypeFnb').classList.toggle('active', type === 'fnb');
            document.getElementById('btnTypeBar').classList.toggle('active', type === 'bar');
            cart = []; // clear cart on type change
            updateCartSummary();
            filterCategory(0);
        }

        function filterCategory(catId) {
            document.querySelectorAll('.category-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(`cat-tab-${catId}`).classList.add('active');

            // Load items via Ajax
            fetch(`waiter/items/${catId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    menuItems = data.items;
                    renderMenuItems();
                }
            });
        }

        function renderMenuItems() {
            let container = document.getElementById('itemsContainer');
            container.innerHTML = '';

            menuItems.forEach(item => {
                let cartQty = getCartQty(item.id);
                let row = `
                    <div class="menu-item-row">
                        <div>
                            <div class="fw-bold text-white fs-5">${item.name}</div>
                            <div class="text-warning fw-bold">₹${parseFloat(item.price).toFixed(2)}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            ${cartQty > 0 ? `
                                <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                                <span class="fw-bold px-2 fs-5 text-white">${cartQty}</span>
                                <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                            ` : `
                                <button class="btn btn-sm btn-outline-warning px-3" onclick="updateQty(${item.id}, 1)">
                                    <i class="las la-plus"></i> Add
                                </button>
                            `}
                        </div>
                    </div>
                `;
                container.innerHTML += row;
            });
        }

        function getCartQty(itemId) {
            let cartItem = cart.find(i => i.id == itemId);
            return cartItem ? cartItem.qty : 0;
        }

        function updateQty(itemId, change) {
            let item = menuItems.find(i => i.id == itemId);
            if (!item) return;

            let cartItem = cart.find(i => i.id == itemId);
            if (cartItem) {
                cartItem.qty += change;
                if (cartItem.qty <= 0) {
                    cart = cart.filter(i => i.id != itemId);
                }
            } else if (change > 0) {
                cart.push({
                    id: item.id,
                    name: item.name,
                    price: parseFloat(item.price),
                    qty: 1
                });
            }

            renderMenuItems();
            updateCartSummary();
        }

        function updateCartSummary() {
            let count = cart.reduce((sum, item) => sum + item.qty, 0);
            let bar = document.getElementById('cartBar');
            
            if (count > 0 && selectedTableId) {
                bar.style.display = 'flex';
                document.getElementById('cartSummary').innerText = `${count} Items (Table: ${selectedTableId})`;
            } else {
                bar.style.display = 'none';
            }
        }

        function openCartDrawer() {
            let list = document.getElementById('cartItemsList');
            list.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                let lineTotal = item.price * item.qty;
                total += lineTotal;
                let row = `
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-bold text-white">${item.name}</div>
                            <div class="small text-muted">₹${item.price.toFixed(2)} x ${item.qty}</div>
                        </div>
                        <div class="fw-bold text-warning">₹${lineTotal.toFixed(2)}</div>
                    </div>
                `;
                list.innerHTML += row;
            });

            document.getElementById('cartTotal').innerText = `₹${total.toFixed(2)}`;
            document.getElementById('drawerBackdrop').style.display = 'block';
            document.getElementById('cartDrawer').classList.add('open');
        }

        function closeCartDrawer() {
            document.getElementById('cartDrawer').classList.remove('open');
            document.getElementById('drawerBackdrop').style.display = 'none';
        }

        function submitOrder() {
            if (!selectedTableId || cart.length === 0) return;

            fetch('waiter/place-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    table_id: selectedTableId,
                    order_type: selectedOrderType,
                    items: cart
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    cart = [];
                    updateCartSummary();
                    closeCartDrawer();
                    filterCategory(0);
                    // Refresh table occupied status or switch section
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }

        function serveOrder(orderId, type) {
            fetch(`waiter/order-status/${orderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    order_type: type,
                    status: 'served'
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>
