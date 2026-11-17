import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/providers/scope_provider.dart';
import '../../core/theme/app_mistral_theme.dart';

/// 48px Compact Scope Row for the AppBar or persistent top bar.
/// Follows the approved Phase 1 budget: max 48px, zero wasted space.
class CompactScopeRow extends StatelessWidget {
  final VoidCallback? onSwitchForbidden;
  final bool Function()? canSwitchNow;

  const CompactScopeRow({
    super.key,
    this.onSwitchForbidden,
    this.canSwitchNow,
  });

  @override
  Widget build(BuildContext context) {
    final scope = context.watch<ScopeProvider>();
    final hasMultiple = scope.hasMultipleScopes;

    return InkWell(
      onTap: hasMultiple
          ? () {
              if (canSwitchNow != null && !canSwitchNow!()) {
                if (onSwitchForbidden != null) onSwitchForbidden!();
                return;
              }
              openScopeSwitcherSheet(context);
            }
          : null,
      borderRadius: BorderRadius.circular(8),
      child: Container(
        height: 44,
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
        decoration: BoxDecoration(
          color: MistralColors.bgSoft,
          borderRadius: BorderRadius.circular(8),
          border: Border.all(color: MistralColors.line, width: 1),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Module Icon / Dot
            _buildModuleIcon(scope.activeModule),
            const SizedBox(width: 8),

            // Truncated Scope Label
            Flexible(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  if (scope.activePropertyName != null &&
                      scope.activePropertyName != scope.activeOutletName)
                    Text(
                      scope.activePropertyName!,
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w500,
                        color: MistralColors.muted,
                        height: 1.1,
                      ),
                    ),
                  Text(
                    scope.activeOutletName ?? scope.activePropertyName ?? 'Select Branch',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 13,
                      fontWeight: FontWeight.w700,
                      color: MistralColors.ink,
                      height: 1.2,
                    ),
                  ),
                ],
              ),
            ),

            if (hasMultiple) ...[
              const SizedBox(width: 6),
              const Icon(
                Icons.keyboard_arrow_down_rounded,
                size: 18,
                color: MistralColors.orange,
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildModuleIcon(String module) {
    IconData icon;
    switch (module.toLowerCase()) {
      case 'restaurant':
        icon = Icons.restaurant_rounded;
        break;
      case 'bar':
        icon = Icons.local_bar_rounded;
        break;
      case 'banquet':
        icon = Icons.celebration_rounded;
        break;
      case 'resort':
        icon = Icons.pool_rounded;
        break;
      case 'hotel':
      default:
        icon = Icons.hotel_rounded;
        break;
    }

    return Container(
      width: 26,
      height: 26,
      decoration: BoxDecoration(
        color: MistralColors.orange.withOpacity(0.12),
        borderRadius: BorderRadius.circular(6),
      ),
      child: Icon(icon, size: 14, color: MistralColors.orange),
    );
  }
}

/// Opens the Astryx-pattern compact scope switcher bottom sheet.
void openScopeSwitcherSheet(BuildContext context) {
  showModalBottomSheet(
    context: context,
    isScrollControlled: true,
    backgroundColor: Colors.transparent,
    builder: (ctx) => const ScopeSwitcherSheet(),
  );
}

class ScopeSwitcherSheet extends StatefulWidget {
  const ScopeSwitcherSheet({super.key});

  @override
  State<ScopeSwitcherSheet> createState() => _ScopeSwitcherSheetState();
}

class _ScopeSwitcherSheetState extends State<ScopeSwitcherSheet> {
  final TextEditingController _searchCtrl = TextEditingController();
  String _searchQuery = '';
  final Set<int> _expandedProperties = {};

  @override
  void initState() {
    super.initState();
    // Auto-expand the property containing current active outlet
    final scope = context.read<ScopeProvider>();
    if (scope.activePropertyId != null) {
      _expandedProperties.add(scope.activePropertyId!);
    }
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final scope = context.watch<ScopeProvider>();
    final query = _searchQuery.trim().toLowerCase();

    // Filter properties and branches
    final filteredProperties = scope.properties.where((prop) {
      final pName = (prop['name']?.toString() ?? '').toLowerCase();
      final branches = (prop['branches'] as List?) ?? [];
      final hasMatchingBranch = branches.any((b) =>
          (b['name']?.toString() ?? '').toLowerCase().contains(query) ||
          (b['module']?.toString() ?? '').toLowerCase().contains(query));
      return query.isEmpty || pName.contains(query) || hasMatchingBranch;
    }).toList();

    return Container(
      constraints: BoxConstraints(
        maxHeight: MediaQuery.of(context).size.height * 0.85,
      ),
      decoration: const BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Drag Handle
          Center(
            child: Container(
              width: 38,
              height: 4,
              margin: const EdgeInsets.only(top: 10, bottom: 8),
              decoration: BoxDecoration(
                color: MistralColors.line,
                borderRadius: BorderRadius.circular(2),
              ),
            ),
          ),

          // Sheet Title
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 6),
            child: Row(
              children: [
                const Text(
                  'Switch Property & Branch',
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                    color: MistralColors.ink,
                  ),
                ),
                const Spacer(),
                IconButton(
                  icon: const Icon(Icons.close_rounded, size: 20, color: MistralColors.muted),
                  onPressed: () => Navigator.pop(context),
                  visualDensity: VisualDensity.compact,
                ),
              ],
            ),
          ),

          // Search Field
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
            child: Container(
              height: 40,
              decoration: BoxDecoration(
                color: MistralColors.bgSoft,
                borderRadius: BorderRadius.circular(10),
                border: Border.all(color: MistralColors.line),
              ),
              child: TextField(
                controller: _searchCtrl,
                onChanged: (val) => setState(() => _searchQuery = val),
                style: const TextStyle(fontSize: 14, color: MistralColors.ink),
                decoration: const InputDecoration(
                  hintText: 'Search properties or branches...',
                  hintStyle: TextStyle(fontSize: 13, color: MistralColors.muted),
                  prefixIcon: Icon(Icons.search_rounded, size: 18, color: MistralColors.muted),
                  border: InputBorder.none,
                  contentPadding: EdgeInsets.symmetric(vertical: 10),
                ),
              ),
            ),
          ),
          const Divider(height: 1, color: MistralColors.line),

          // Hierarchy List
          Flexible(
            child: ListView(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              shrinkWrap: true,
              children: [
                // B3: "All branches" scope — owner and Property Manager only.
                if (scope.allBranchesAvailable && query.isEmpty) ...[
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 8, horizontal: 8),
                    child: Text(
                      'ALL BRANCHES',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.w700,
                        color: MistralColors.muted,
                        letterSpacing: 0.8,
                      ),
                    ),
                  ),
                  for (final prop in scope.properties)
                    _buildAllBranchesRow(
                      prop,
                      scope,
                      isSelected: scope.isAllBranchesScope &&
                          scope.activePropertyId ==
                              (int.tryParse(prop['id'].toString()) ?? 0),
                    ),
                ],

                for (final prop in filteredProperties)
                  _buildPropertyAccordion(prop, scope, query),

                // Standalone Outlets
                if (scope.standaloneOutlets.isNotEmpty) ...[
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 8, horizontal: 8),
                    child: Text(
                      'STANDALONE OUTLETS',
                      style: TextStyle(
                        fontSize: 11,
                        fontWeight: FontWeight.w700,
                        color: MistralColors.muted,
                        letterSpacing: 0.8,
                      ),
                    ),
                  ),
                  for (final out in scope.standaloneOutlets)
                    _buildBranchRow(out, scope),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPropertyAccordion(
    Map<String, dynamic> prop,
    ScopeProvider scope,
    String query,
  ) {
    final propId = int.tryParse(prop['id'].toString()) ?? 0;
    final propName = prop['name']?.toString() ?? 'Property';
    final branches = List<Map<String, dynamic>>.from(prop['branches'] ?? []);
    final isExpanded = _expandedProperties.contains(propId) || query.isNotEmpty;
    final isCurrentProp = scope.activePropertyId == propId;

    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      decoration: BoxDecoration(
        color: isCurrentProp ? MistralColors.bgSoft : MistralColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: isCurrentProp ? MistralColors.orange.withOpacity(0.3) : MistralColors.line,
        ),
      ),
      child: Column(
        children: [
          // Property Header Row
          InkWell(
            onTap: () {
              setState(() {
                if (_expandedProperties.contains(propId)) {
                  _expandedProperties.remove(propId);
                } else {
                  _expandedProperties.add(propId);
                }
              });
            },
            borderRadius: BorderRadius.circular(12),
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
              child: Row(
                children: [
                  const Icon(Icons.business_rounded, size: 20, color: MistralColors.ink),
                  const SizedBox(width: 10),
                  Expanded(
                    child: Text(
                      propName,
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: isCurrentProp ? FontWeight.w700 : FontWeight.w600,
                        color: MistralColors.ink,
                      ),
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                    decoration: BoxDecoration(
                      color: MistralColors.bgTert,
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      '${branches.length} ${branches.length == 1 ? "branch" : "branches"}',
                      style: const TextStyle(fontSize: 11, color: MistralColors.muted),
                    ),
                  ),
                  const SizedBox(width: 6),
                  Icon(
                    isExpanded ? Icons.keyboard_arrow_up_rounded : Icons.keyboard_arrow_down_rounded,
                    size: 18,
                    color: MistralColors.muted,
                  ),
                ],
              ),
            ),
          ),

          // Branches List
          if (isExpanded) ...[
            const Divider(height: 1, color: MistralColors.line),
            Padding(
              padding: const EdgeInsets.only(left: 16, right: 8, bottom: 6),
              child: Column(
                children: [
                  for (final b in branches)
                    _buildBranchRow(b, scope),
                ],
              ),
            ),
          ],
        ],
      ),
    );
  }

  /// B1: try the switch; when a POS order is open, offer the draft option
  /// instead of silently leaving the user on the old scope.
  Future<void> _attemptSwitch(
    ScopeProvider scope, {
    int? outletId,
    int? propertyId,
    String? scopeMode,
  }) async {
    if (scope.hasOpenPosOrder) {
      final proceed = await _showPosBlockDialog();
      if (proceed != true) return;
      final ok = await scope.draftOpenPosOrderAndSwitch();
      if (!mounted) return;
      if (ok) {
        Navigator.pop(context);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Could not save the order as a draft. Still on the current branch.')),
        );
      }
      return;
    }
    final ok = await scope.switchScope(
      outletId: outletId,
      propertyId: propertyId,
      scopeMode: scopeMode,
    );
    if (!mounted) return;
    if (ok) {
      Navigator.pop(context);
    } else if (scope.posOrderBlocked) {
      final proceed = await _showPosBlockDialog();
      if (proceed == true) {
        final drafted = await scope.draftOpenPosOrderAndSwitch();
        if (mounted && drafted) Navigator.pop(context);
      }
    }
  }

  Future<bool?> _showPosBlockDialog() {
    return showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Open POS order'),
        content: const Text(
          'A POS order is still open on this branch. Switch anyway and save it as a draft, or stay here and finish it first.',
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Stay here'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Save as draft & switch'),
          ),
        ],
      ),
    );
  }

  Widget _buildAllBranchesRow(
    Map<String, dynamic> prop,
    ScopeProvider scope, {
    required bool isSelected,
  }) {
    final propId = int.tryParse(prop['id'].toString()) ?? 0;
    final propName = prop['name']?.toString() ?? 'Property';
    final branches = (prop['branches'] as List?) ?? [];

    return InkWell(
      onTap: () async {
        await _attemptSwitch(scope, propertyId: propId, scopeMode: 'all');
      },
      borderRadius: BorderRadius.circular(8),
      child: Container(
        margin: const EdgeInsets.only(bottom: 8),
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 10),
        decoration: BoxDecoration(
          color: isSelected ? MistralColors.orange.withOpacity(0.08) : Colors.transparent,
          borderRadius: BorderRadius.circular(8),
          border: Border.all(
            color: isSelected ? MistralColors.orange.withOpacity(0.3) : MistralColors.line,
          ),
        ),
        child: Row(
          children: [
            const Icon(Icons.account_tree_rounded, size: 16, color: MistralColors.muted),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'All branches — $propName',
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: isSelected ? FontWeight.w700 : FontWeight.w500,
                      color: isSelected ? MistralColors.orange : MistralColors.ink,
                    ),
                  ),
                  Text(
                    '${branches.length} ${branches.length == 1 ? "branch" : "branches"} combined',
                    style: const TextStyle(fontSize: 11, color: MistralColors.muted),
                  ),
                ],
              ),
            ),
            if (isSelected)
              const Icon(Icons.check_circle_rounded, size: 18, color: MistralColors.orange),
          ],
        ),
      ),
    );
  }

  Widget _buildBranchRow(Map<String, dynamic> branch, ScopeProvider scope) {
    final bId = int.tryParse(branch['id'].toString()) ?? 0;
    final bName = branch['name']?.toString() ?? 'Branch';
    final module = branch['module']?.toString() ?? 'hotel';
    final isSelected = scope.activeOutletId == bId && !scope.isAllBranchesScope;

    return InkWell(
      onTap: () async {
        await _attemptSwitch(scope, outletId: bId);
      },
      borderRadius: BorderRadius.circular(8),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 10),
        decoration: BoxDecoration(
          color: isSelected ? MistralColors.orange.withOpacity(0.08) : Colors.transparent,
          borderRadius: BorderRadius.circular(8),
        ),
        child: Row(
          children: [
            Icon(
              _getModuleIconData(module),
              size: 16,
              color: isSelected ? MistralColors.orange : MistralColors.muted,
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    bName,
                    style: TextStyle(
                      fontSize: 13,
                      fontWeight: isSelected ? FontWeight.w700 : FontWeight.w500,
                      color: isSelected ? MistralColors.orange : MistralColors.ink,
                    ),
                  ),
                  if (branch['city'] != null)
                    Text(
                      branch['city'].toString(),
                      style: const TextStyle(fontSize: 11, color: MistralColors.muted),
                    ),
                ],
              ),
            ),
            if (isSelected)
              const Icon(Icons.check_circle_rounded, size: 18, color: MistralColors.orange),
          ],
        ),
      ),
    );
  }

  IconData _getModuleIconData(String module) {
    switch (module.toLowerCase()) {
      case 'restaurant':
        return Icons.restaurant_rounded;
      case 'bar':
        return Icons.local_bar_rounded;
      case 'banquet':
        return Icons.celebration_rounded;
      case 'resort':
        return Icons.pool_rounded;
      case 'hotel':
      default:
        return Icons.hotel_rounded;
    }
  }
}
