import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/outlet_provider.dart';
import '../providers/active_module_provider.dart';

class OutletSelectionWidget extends StatelessWidget {
  const OutletSelectionWidget({super.key});

  @override
  Widget build(BuildContext context) {
    final outletProvider = context.watch<OutletProvider>();
    final activeModuleProvider = context.watch<ActiveModuleProvider>();
    
    if (outletProvider.loading) {
      return const Padding(
        padding: EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
        child: SizedBox(
          height: 40,
          child: Center(child: CircularProgressIndicator()),
        ),
      );
    }

    if (outletProvider.outlets.isEmpty) {
      return Container(); // No outlets to show
    }

    final currentModule = activeModuleProvider.activeModule;
    final moduleOutlets = outletProvider.getOutletsByModule(currentModule);
    
    if (moduleOutlets.length <= 1) {
      // Only one outlet for this module, no need to show selection
      return Container();
    }

    final currentOutlet = outletProvider.currentOutlet;
    final isCurrentOutletInModule = currentOutlet != null && 
        moduleOutlets.any((outlet) => outlet['id'] == currentOutlet['id']);
    
    final displayOutlet = isCurrentOutletInModule ? currentOutlet : moduleOutlets.first;

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
      child: Card(
        elevation: 2,
        child: Padding(
          padding: const EdgeInsets.all(12.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    'Current Outlet',
                    style: Theme.of(context).textTheme.titleSmall?.copyWith(
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  if (moduleOutlets.length > 1)
                    TextButton(
                      onPressed: () => _showOutletSelectionDialog(
                        context, 
                        outletProvider, 
                        activeModuleProvider,
                        moduleOutlets,
                      ),
                      child: const Text('Change'),
                    ),
                ],
              ),
              const SizedBox(height: 8),
              Row(
                children: [
                  Icon(
                    _getOutletIcon(currentModule),
                    size: 24,
                    color: Theme.of(context).colorScheme.primary,
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          displayOutlet['name'] ?? 'Unnamed Outlet',
                          style: Theme.of(context).textTheme.bodyLarge?.copyWith(
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                        if (displayOutlet['business_name'] != null)
                          Text(
                            displayOutlet['business_name']!,
                            style: Theme.of(context).textTheme.bodySmall?.copyWith(
                              color: Theme.of(context).colorScheme.onSurface.withOpacity(0.7),
                            ),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                        if (displayOutlet['address'] != null)
                          Text(
                            displayOutlet['address']!,
                            style: Theme.of(context).textTheme.bodySmall?.copyWith(
                              color: Theme.of(context).colorScheme.onSurface.withOpacity(0.6),
                            ),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                      ],
                    ),
                  ),
                  if (displayOutlet['is_default'] == true)
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: Theme.of(context).colorScheme.primary.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(4),
                      ),
                      child: Text(
                        'Default',
                        style: Theme.of(context).textTheme.labelSmall?.copyWith(
                          color: Theme.of(context).colorScheme.primary,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                ],
              ),
              if (moduleOutlets.length > 1)
                Padding(
                  padding: const EdgeInsets.only(top: 8.0),
                  child: Text(
                    '${moduleOutlets.length} outlets available for ${_getModuleDisplayName(currentModule)}',
                    style: Theme.of(context).textTheme.bodySmall?.copyWith(
                      color: Theme.of(context).colorScheme.onSurface.withOpacity(0.5),
                    ),
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }

  void _showOutletSelectionDialog(
    BuildContext context,
    OutletProvider outletProvider,
    ActiveModuleProvider activeModuleProvider,
    List<Map<String, dynamic>> moduleOutlets,
  ) {
    final currentModule = activeModuleProvider.activeModule;
    
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Select ${_getModuleDisplayName(currentModule)} Outlet'),
        content: SizedBox(
          width: double.maxFinite,
          child: ListView.builder(
            shrinkWrap: true,
            itemCount: moduleOutlets.length,
            itemBuilder: (context, index) {
              final outlet = moduleOutlets[index];
              final isCurrent = outletProvider.currentOutlet?['id'] == outlet['id'];
              
              return ListTile(
                leading: Icon(
                  _getOutletIcon(currentModule),
                  color: isCurrent 
                    ? Theme.of(context).colorScheme.primary 
                    : Theme.of(context).colorScheme.onSurface.withOpacity(0.6),
                ),
                title: Text(outlet['name'] ?? 'Unnamed Outlet'),
                subtitle: outlet['business_name'] != null 
                  ? Text(outlet['business_name']!)
                  : null,
                trailing: isCurrent 
                  ? Icon(Icons.check, color: Theme.of(context).colorScheme.primary)
                  : null,
                onTap: () {
                  outletProvider.setCurrentOutlet(outlet);
                  Navigator.pop(context);
                },
              );
            },
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel'),
          ),
        ],
      ),
    );
  }

  IconData _getOutletIcon(String module) {
    switch (module) {
      case 'hotel':
        return Icons.hotel;
      case 'restaurant':
        return Icons.restaurant;
      case 'bar':
        return Icons.local_bar;
      case 'banquet':
        return Icons.celebration;
      case 'resort':
        return Icons.beach_access;
      default:
        return Icons.business;
    }
  }

  String _getModuleDisplayName(String module) {
    switch (module) {
      case 'hotel':
        return 'Hotel';
      case 'restaurant':
        return 'Restaurant';
      case 'bar':
        return 'Bar';
      case 'banquet':
        return 'Banquet';
      case 'resort':
        return 'Resort';
      default:
        return module;
    }
  }
}