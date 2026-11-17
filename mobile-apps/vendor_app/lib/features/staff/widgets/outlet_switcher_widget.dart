import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import '../auth/providers/staff_auth_provider.dart';
import '../auth/models/staff_user_model.dart';

class OutletSwitcherWidget extends StatelessWidget {
  const OutletSwitcherWidget({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final staffAuth = Provider.of<StaffAuthProvider>(context);
    final staff = staffAuth.currentStaff;
    final activeOutlet = staffAuth.activeOutlet;

    if (staff == null || activeOutlet == null) {
      return const SizedBox.shrink();
    }

    return Container(
      color: MistralColors.orangeDeep,
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      child: Row(
        children: [
          const Icon(Icons.storefront_rounded, color: Colors.white, size: 20),
          const SizedBox(width: 8),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'ACTIVE OUTLET (FLOATING STAFF)',
                  style: TextStyle(
                    color: MistralColors.muted,
                    fontSize: 10,
                    fontWeight: FontWeight.bold,
                    letterSpacing: 0.8,
                  ),
                ),
                Text(
                  '${activeOutlet.name} (${activeOutlet.type.toUpperCase()})',
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 13,
                    fontWeight: FontWeight.bold,
                  ),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.swap_horiz_rounded, color: Colors.white),
            tooltip: 'Switch Working Outlet',
            onPressed: () => _showOutletSwitchModal(context, staffAuth),
          ),
        ],
      ),
    );
  }

  void _showOutletSwitchModal(BuildContext context, StaffAuthProvider staffAuth) {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        final outlets = staffAuth.currentStaff?.authorizedOutlets ?? [];
        return Container(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Select Active Outlet',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  // Group 8 (FA-323): the badge reflects the real
                  // device-linked state from GET /api/staff/me. When
                  // this device is not linked yet, tapping links it
                  // (POST /api/staff/auth/verify-device).
                  if (staffAuth.currentStaff?.isDeviceLinked == true)
                    Container(
                      padding: const EdgeInsets.symmetric(
                          horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: MistralColors.mint,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: const [
                          Icon(Icons.verified_user_rounded,
                              color: MistralColors.green, size: 14),
                          SizedBox(width: 4),
                          Text('Device Linked',
                              style: TextStyle(
                                  color: MistralColors.green,
                                  fontSize: 11,
                                  fontWeight: FontWeight.bold)),
                        ],
                      ),
                    )
                  else
                    InkWell(
                      onTap: () async {
                        await staffAuth.linkDevice();
                        if (ctx.mounted) Navigator.pop(ctx);
                      },
                      child: Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: MistralColors.bgSoft,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: const [
                            Icon(Icons.link_rounded,
                                color: MistralColors.yellow, size: 14),
                            SizedBox(width: 4),
                            Text('Link this device',
                                style: TextStyle(
                                    color: MistralColors.yellow,
                                    fontSize: 11,
                                    fontWeight: FontWeight.bold)),
                          ],
                        ),
                      ),
                    ),
                ],
              ),
              const SizedBox(height: 6),
              const Text(
                'As floating staff, you can switch context to any authorized property in real-time.',
                style: TextStyle(color: MistralColors.muted, fontSize: 12),
              ),
              const Divider(height: 24),
              Flexible(
                child: ListView.builder(
                  shrinkWrap: true,
                  itemCount: outlets.length,
                  itemBuilder: (context, index) {
                    final outlet = outlets[index];
                    final isSelected = outlet.id == staffAuth.activeOutlet?.id;

                    return Card(
                      elevation: isSelected ? 3 : 1,
                      color: isSelected ? MistralColors.bgSoft : MistralColors.surface,
                      margin: const EdgeInsets.symmetric(vertical: 4),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                        side: BorderSide(
                          color: isSelected ? MistralColors.yellow : MistralColors.line,
                          width: isSelected ? 1.5 : 1,
                        ),
                      ),
                      child: ListTile(
                        leading: CircleAvatar(
                          backgroundColor: isSelected ? MistralColors.yellow : MistralColors.line,
                          child: Icon(
                            outlet.type == 'bar'
                                ? Icons.local_bar_rounded
                                : outlet.type == 'restaurant'
                                    ? Icons.restaurant_rounded
                                    : Icons.hotel_rounded,
                            color: MistralColors.ink,
                            size: 20,
                          ),
                        ),
                        title: Text(outlet.name, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                        subtitle: Text('${outlet.address} • ${outlet.type.toUpperCase()}', style: const TextStyle(fontSize: 11)),
                        trailing: isSelected
                            ? const Icon(Icons.check_circle_rounded, color: MistralColors.yellow)
                            : const Icon(Icons.arrow_forward_ios_rounded, size: 14, color: MistralColors.muted),
                        onTap: () {
                          staffAuth.switchOutlet(outlet);
                          Navigator.pop(ctx);
                        },
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        );
      },
    );
  }
}
