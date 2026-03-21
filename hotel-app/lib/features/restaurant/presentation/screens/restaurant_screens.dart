import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// Restaurant Categories - matches owner/restaurant/category/index.blade.php
class RestaurantCategoriesScreen extends StatelessWidget {
  const RestaurantCategoriesScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Categories', apiPath: 'owner/restaurant/categories', itemLabel: 'Category',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Category Name', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Areas - matches owner/restaurant/area/index.blade.php
class RestaurantAreasScreen extends StatelessWidget {
  const RestaurantAreasScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Areas', apiPath: 'owner/restaurant/areas', itemLabel: 'Area',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'capacity', label: 'Capacity'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Area Name', required: true),
        CrudField(key: 'capacity', label: 'Capacity', type: CrudFieldType.number),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Groups - matches owner/restaurant/group/index.blade.php
class RestaurantGroupsScreen extends StatelessWidget {
  const RestaurantGroupsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Groups', apiPath: 'owner/restaurant/groups', itemLabel: 'Group',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Group Name', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Tables - matches owner/restaurant/table/index.blade.php
class RestaurantTablesScreen extends StatelessWidget {
  const RestaurantTablesScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Tables', apiPath: 'owner/restaurant/tables', itemLabel: 'Table',
      nameKey: 'table_number',
      columns: [
        CrudColumn(key: 'table_number', label: 'Table No.'),
        CrudColumn(key: 'area_name', label: 'Area'),
        CrudColumn(key: 'capacity', label: 'Capacity'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'table_number', label: 'Table Number', required: true),
        CrudField(key: 'area_id', label: 'Area ID', type: CrudFieldType.number),
        CrudField(key: 'capacity', label: 'Capacity', type: CrudFieldType.number, required: true),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Variants - matches owner/restaurant/variant/index.blade.php
class RestaurantVariantsScreen extends StatelessWidget {
  const RestaurantVariantsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Variants', apiPath: 'owner/restaurant/variants', itemLabel: 'Variant',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Variant Name', required: true),
        CrudField(key: 'type', label: 'Type', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'size', label: 'Size'),
          CrudOption(value: 'flavor', label: 'Flavor'),
          CrudOption(value: 'topping', label: 'Topping'),
          CrudOption(value: 'other', label: 'Other'),
        ]),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Suppliers - matches owner/restaurant/supplier/index.blade.php
class RestaurantSuppliersScreen extends StatelessWidget {
  const RestaurantSuppliersScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Suppliers', apiPath: 'owner/restaurant/suppliers', itemLabel: 'Supplier',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'phone', label: 'Phone'),
        CrudColumn(key: 'email', label: 'Email'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Supplier Name', required: true),
        CrudField(key: 'phone', label: 'Phone', type: CrudFieldType.phone),
        CrudField(key: 'email', label: 'Email', type: CrudFieldType.email),
        CrudField(key: 'address', label: 'Address', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Inventory Items - matches owner/restaurant/inventory-item/index.blade.php
class RestaurantInventoryItemsScreen extends StatelessWidget {
  const RestaurantInventoryItemsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Inventory Items', apiPath: 'owner/restaurant/inventory/items', itemLabel: 'Item',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'unit', label: 'Unit'),
        CrudColumn(key: 'current_stock', label: 'Stock'),
        CrudColumn(key: 'min_stock', label: 'Min Stock'),
        CrudColumn(key: 'cost_per_unit', label: 'Cost/Unit'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Item Name', required: true),
        CrudField(key: 'unit', label: 'Unit', hint: 'kg, liters, pcs'),
        CrudField(key: 'current_stock', label: 'Current Stock', type: CrudFieldType.number),
        CrudField(key: 'min_stock', label: 'Min Stock Level', type: CrudFieldType.number),
        CrudField(key: 'cost_per_unit', label: 'Cost Per Unit', type: CrudFieldType.number),
        CrudField(key: 'supplier_id', label: 'Supplier ID', type: CrudFieldType.number),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Restaurant Inventory Alerts - matches owner/restaurant/inventory-item/alerts.blade.php
class RestaurantInventoryAlertsScreen extends StatelessWidget {
  const RestaurantInventoryAlertsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Inventory Alerts', apiPath: 'owner/restaurant/inventory/alerts', itemLabel: 'Alert',
      canAdd: false, canDelete: false,
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'current_stock', label: 'Current Stock'),
        CrudColumn(key: 'min_stock', label: 'Min Stock'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

/// Restaurant Purchases - matches owner/restaurant/purchase/index.blade.php
class RestaurantPurchasesScreen extends StatelessWidget {
  const RestaurantPurchasesScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Purchases', apiPath: 'owner/restaurant/purchases', itemLabel: 'Purchase',
      nameKey: 'receipt_number',
      columns: [
        CrudColumn(key: 'receipt_number', label: 'Receipt #'),
        CrudColumn(key: 'supplier_name', label: 'Supplier'),
        CrudColumn(key: 'date', label: 'Date'),
        CrudColumn(key: 'total_amount', label: 'Total'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'supplier_id', label: 'Supplier ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date, required: true),
        CrudField(key: 'total_amount', label: 'Total Amount', type: CrudFieldType.number),
        CrudField(key: 'notes', label: 'Notes', type: CrudFieldType.textarea),
      ],
    );
  }
}

/// Restaurant Waste Log - matches owner/restaurant/waste-log/index.blade.php
class RestaurantWasteLogScreen extends StatelessWidget {
  const RestaurantWasteLogScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Waste Log', apiPath: 'owner/restaurant/waste', itemLabel: 'Entry',
      nameKey: 'item_name',
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'quantity', label: 'Quantity'),
        CrudColumn(key: 'reason', label: 'Reason'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [
        CrudField(key: 'inventory_item_id', label: 'Inventory Item ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'quantity', label: 'Quantity', type: CrudFieldType.number, required: true),
        CrudField(key: 'reason', label: 'Reason', type: CrudFieldType.textarea),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date),
      ],
    );
  }
}

/// Restaurant Damage Log - matches owner/restaurant/damage/index.blade.php
class RestaurantDamageLogScreen extends StatelessWidget {
  const RestaurantDamageLogScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Damage Log', apiPath: 'owner/restaurant/damage', itemLabel: 'Entry',
      nameKey: 'item_name',
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'quantity', label: 'Quantity'),
        CrudColumn(key: 'reason', label: 'Reason'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [
        CrudField(key: 'inventory_item_id', label: 'Inventory Item ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'quantity', label: 'Quantity', type: CrudFieldType.number, required: true),
        CrudField(key: 'reason', label: 'Reason', type: CrudFieldType.textarea),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date),
      ],
    );
  }
}

/// Restaurant Return Log - matches owner/restaurant/return/index.blade.php
class RestaurantReturnLogScreen extends StatelessWidget {
  const RestaurantReturnLogScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Return Log', apiPath: 'owner/restaurant/return', itemLabel: 'Entry',
      nameKey: 'item_name',
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'quantity', label: 'Quantity'),
        CrudColumn(key: 'supplier_name', label: 'Supplier'),
        CrudColumn(key: 'reason', label: 'Reason'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [
        CrudField(key: 'inventory_item_id', label: 'Inventory Item ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'quantity', label: 'Quantity', type: CrudFieldType.number, required: true),
        CrudField(key: 'supplier_id', label: 'Supplier ID', type: CrudFieldType.number),
        CrudField(key: 'reason', label: 'Reason', type: CrudFieldType.textarea),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date),
      ],
    );
  }
}

/// Restaurant Kitchen Orders - matches owner/restaurant/kitchen/index.blade.php
class RestaurantKitchenScreen extends StatelessWidget {
  const RestaurantKitchenScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Kitchen', apiPath: 'owner/restaurant/kitchen', itemLabel: 'Order',
      nameKey: 'order_number', canAdd: false, canDelete: false,
      columns: [
        CrudColumn(key: 'order_number', label: 'Order #'),
        CrudColumn(key: 'table_number', label: 'Table'),
        CrudColumn(key: 'items_count', label: 'Items'),
        CrudColumn(key: 'status', label: 'Status'),
        CrudColumn(key: 'created_at', label: 'Time'),
      ],
      formFields: [
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'pending', label: 'Pending'),
          CrudOption(value: 'preparing', label: 'Preparing'),
          CrudOption(value: 'ready', label: 'Ready'),
          CrudOption(value: 'served', label: 'Served'),
        ]),
      ],
    );
  }
}

/// Restaurant Live Orders - matches owner/restaurant/order/live.blade.php
class RestaurantLiveOrdersScreen extends StatelessWidget {
  const RestaurantLiveOrdersScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Live Orders', apiPath: 'owner/restaurant/orders/live', itemLabel: 'Order',
      nameKey: 'order_number', canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'order_number', label: 'Order #'),
        CrudColumn(key: 'table_number', label: 'Table'),
        CrudColumn(key: 'items_count', label: 'Items'),
        CrudColumn(key: 'total_amount', label: 'Total'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

/// Restaurant POS - matches owner/restaurant/pos.blade.php
class RestaurantPosScreen extends StatelessWidget {
  const RestaurantPosScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'POS', apiPath: 'owner/restaurant/pos', itemLabel: 'Transaction',
      nameKey: 'transaction_id', canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'transaction_id', label: 'Transaction'),
        CrudColumn(key: 'order_number', label: 'Order'),
        CrudColumn(key: 'amount', label: 'Amount'),
        CrudColumn(key: 'payment_method', label: 'Method'),
        CrudColumn(key: 'created_at', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

/// Restaurant Inventory Movements
class RestaurantInventoryMovementsScreen extends StatelessWidget {
  const RestaurantInventoryMovementsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Inventory Movements', apiPath: 'owner/restaurant/inventory/movements', itemLabel: 'Movement',
      nameKey: 'item_name', canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'quantity', label: 'Qty'),
        CrudColumn(key: 'reference', label: 'Reference'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

// ─── Restaurant Reports ───

class RestaurantDailySalesScreen extends StatelessWidget {
  const RestaurantDailySalesScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Daily Sales', apiPath: 'owner/restaurant/reports/daily', itemLabel: 'Report',
      nameKey: 'date', canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'date', label: 'Date'),
        CrudColumn(key: 'total_orders', label: 'Orders'),
        CrudColumn(key: 'total_revenue', label: 'Revenue'),
        CrudColumn(key: 'total_items', label: 'Items Sold'),
      ],
      formFields: [],
    );
  }
}

class RestaurantOrderTypeSummaryScreen extends StatelessWidget {
  const RestaurantOrderTypeSummaryScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Order Type Summary', apiPath: 'owner/restaurant/reports/types', itemLabel: 'Report',
      nameKey: 'type', canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'type', label: 'Order Type'),
        CrudColumn(key: 'count', label: 'Count'),
        CrudColumn(key: 'total_amount', label: 'Total'),
      ],
      formFields: [],
    );
  }
}

class RestaurantTopItemsScreen extends StatelessWidget {
  const RestaurantTopItemsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Top Items', apiPath: 'owner/restaurant/reports/top', itemLabel: 'Item',
      canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'name', label: 'Item'),
        CrudColumn(key: 'total_quantity', label: 'Qty Sold'),
        CrudColumn(key: 'total_revenue', label: 'Revenue'),
      ],
      formFields: [],
    );
  }
}

class RestaurantConsumptionScreen extends StatelessWidget {
  const RestaurantConsumptionScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Inventory Consumption', apiPath: 'owner/restaurant/reports/consumption', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'consumed', label: 'Consumed'),
        CrudColumn(key: 'unit', label: 'Unit'),
        CrudColumn(key: 'cost', label: 'Cost'),
      ],
      nameKey: 'item_name', formFields: [],
    );
  }
}

class RestaurantStockOnHandScreen extends StatelessWidget {
  const RestaurantStockOnHandScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Stock on Hand', apiPath: 'owner/restaurant/reports/stock', itemLabel: 'Item',
      canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'name', label: 'Item'),
        CrudColumn(key: 'current_stock', label: 'Stock'),
        CrudColumn(key: 'unit', label: 'Unit'),
        CrudColumn(key: 'value', label: 'Value'),
      ],
      formFields: [],
    );
  }
}

class RestaurantMovementReportScreen extends StatelessWidget {
  const RestaurantMovementReportScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Movement Report', apiPath: 'owner/restaurant/reports/movement', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'item_name',
      columns: [
        CrudColumn(key: 'item_name', label: 'Item'),
        CrudColumn(key: 'opening', label: 'Opening'),
        CrudColumn(key: 'received', label: 'Received'),
        CrudColumn(key: 'consumed', label: 'Consumed'),
        CrudColumn(key: 'closing', label: 'Closing'),
      ],
      formFields: [],
    );
  }
}

class RestaurantCogsScreen extends StatelessWidget {
  const RestaurantCogsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'COGS Summary', apiPath: 'owner/restaurant/reports/cogs', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'category',
      columns: [
        CrudColumn(key: 'category', label: 'Category'),
        CrudColumn(key: 'cost', label: 'Cost'),
        CrudColumn(key: 'revenue', label: 'Revenue'),
        CrudColumn(key: 'margin', label: 'Margin %'),
      ],
      formFields: [],
    );
  }
}

class RestaurantPurchasesSummaryScreen extends StatelessWidget {
  const RestaurantPurchasesSummaryScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Purchases Summary', apiPath: 'owner/restaurant/reports/purchases', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'supplier_name',
      columns: [
        CrudColumn(key: 'supplier_name', label: 'Supplier'),
        CrudColumn(key: 'total_purchases', label: 'Purchases'),
        CrudColumn(key: 'total_amount', label: 'Total'),
      ],
      formFields: [],
    );
  }
}

class RestaurantGuestPaymentsScreen extends StatelessWidget {
  const RestaurantGuestPaymentsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Guest Room Payments', apiPath: 'owner/restaurant/reports/guest-payments', itemLabel: 'Payment',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'guest_name',
      columns: [
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'order_number', label: 'Order'),
        CrudColumn(key: 'amount', label: 'Amount'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

/// Restaurant Settings
class RestaurantSettingsScreen extends StatelessWidget {
  const RestaurantSettingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Restaurant Settings', apiPath: 'owner/restaurant/settings', itemLabel: 'Setting',
      canAdd: false, canDelete: false,
      columns: [
        CrudColumn(key: 'key', label: 'Setting'),
        CrudColumn(key: 'value', label: 'Value'),
      ],
      nameKey: 'key',
      formFields: [
        CrudField(key: 'value', label: 'Value', required: true),
      ],
    );
  }
}
