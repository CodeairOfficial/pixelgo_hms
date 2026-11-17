import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import '../providers/guest_provider.dart';

class InHouseGuestsScreen extends StatefulWidget {
  const InHouseGuestsScreen({super.key});

  @override
  State<InHouseGuestsScreen> createState() => _InHouseGuestsScreenState();
}

class _InHouseGuestsScreenState extends State<InHouseGuestsScreen> {
  final _searchCtrl = TextEditingController();

  static const _modules = [null, 'hotel', 'restaurant', 'bar', 'banquet', 'resort'];
  static const _moduleLabels = ['All', 'Hotel', 'Restaurant', 'Bar', 'Banquet', 'Resort'];

  int _moduleIdx = 0;
  String? _selectedOutletId;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final p = context.read<GuestProvider>();
      p.loadInHouseGuests();
      p.loadOutlets(module: 'hotel');
    });
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  void _applyFilters() {
    context.read<GuestProvider>().setInHouseFilters(
      search: _searchCtrl.text.trim(),
      moduleType: _modules[_moduleIdx],
      outletId: _selectedOutletId,
    );
  }

  Color _moduleColor(String? module) {
    switch (module?.toString().toLowerCase()) {
      case 'hotel': return MistralColors.blue;
      case 'restaurant': return MistralColors.orange;
      case 'bar': return MistralColors.blue;
      case 'banquet': return MistralColors.green;
      case 'resort': return MistralColors.green;
      default: return MistralColors.blue;
    }
  }

  String _moduleLabel(dynamic val) {
    final s = val?.toString() ?? '';
    switch (s) {
      case 'hotel': return 'Hotel';
      case 'restaurant': return 'Restaurant';
      case 'bar': return 'Bar';
      case 'banquet': return 'Banquet';
      case 'resort': return 'Resort';
      default: return 'Hotel';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('In-House Guests'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => context.read<GuestProvider>().refreshInHouseGuests(),
          ),
        ],
      ),
      body: Consumer<GuestProvider>(
        builder: (context, provider, _) {
          return Column(
            children: [
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                child: TextField(
                  controller: _searchCtrl,
                  decoration: InputDecoration(
                    hintText: 'Search guests...',
                    prefixIcon: const Icon(Icons.search),
                    suffixIcon: _searchCtrl.text.isNotEmpty
                        ? IconButton(
                            icon: const Icon(Icons.clear),
                            onPressed: () {
                              _searchCtrl.clear();
                              _applyFilters();
                            },
                          )
                        : null,
                  ),
                  onSubmitted: (_) => _applyFilters(),
                ),
              ),
              SizedBox(
                height: 40,
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: 12),
                  itemCount: _moduleLabels.length,
                  itemBuilder: (_, i) => Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: ChoiceChip(
                      label: Text(_moduleLabels[i]),
                      selected: _moduleIdx == i,
                      onSelected: (_sel) {
                        setState(() {
                          _moduleIdx = i;
                          _selectedOutletId = null;
                        });
                        final mod = _modules[i];
                        if (mod != null) {
                          provider.loadOutlets(module: mod);
                        }
                        _applyFilters();
                      },
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 4),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12),
                child: DropdownButtonFormField<String>(
                  value: _selectedOutletId,
                  isExpanded: true,
                  decoration: const InputDecoration(
                    contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                    border: OutlineInputBorder(),
                    labelText: 'Outlet',
                  ),
                  items: [
                    const DropdownMenuItem<String>(
                      value: null,
                      child: Text('All Outlets'),
                    ),
                    ...provider.outlets.map((o) => DropdownMenuItem<String>(
                          value: o['id']?.toString(),
                          child: Text(
                            o['name']?.toString() ?? '',
                            overflow: TextOverflow.ellipsis,
                          ),
                        )),
                  ],
                  onChanged: (v) {
                    setState(() => _selectedOutletId = v);
                    _applyFilters();
                  },
                ),
              ),
              const SizedBox(height: 8),
              Expanded(child: _buildBody(provider)),
            ],
          );
        },
      ),
    );
  }

  Widget _buildBody(GuestProvider p) {
    if (p.inHouseLoading && p.inHouseGuests.isEmpty) {
      return const Center(child: CircularProgressIndicator());
    }

    if (p.inHouseError != null && p.inHouseGuests.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
              const SizedBox(height: 12),
              const Text(
                'Could not load in-house guests',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                p.inHouseError ?? '',
                textAlign: TextAlign.center,
                style: const TextStyle(color: MistralColors.muted, fontSize: 12),
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: () => p.refreshInHouseGuests(),
                icon: const Icon(Icons.refresh),
                label: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    if (p.inHouseGuests.isEmpty) {
      return RefreshIndicator(
        onRefresh: () => p.refreshInHouseGuests(),
        child: ListView(
          children: [
            SizedBox(height: MediaQuery.of(context).size.height * 0.25),
            const Center(
              child: Padding(
                padding: EdgeInsets.all(24),
                child: Text(
                  'No in-house guests at the moment.',
                  textAlign: TextAlign.center,
                  style: TextStyle(color: MistralColors.muted),
                ),
              ),
            ),
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: () => p.refreshInHouseGuests(),
      child: ListView.builder(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
        itemCount: p.inHouseGuests.length,
        itemBuilder: (_, index) {
          final g = p.inHouseGuests[index];
          final guest = g['guest'] is Map ? Map<String, dynamic>.from(g['guest']) : g;
          final name = guest['name']?.toString() ?? guest['username']?.toString() ?? 'N/A';
          final roomNo = g['room_number']?.toString() ?? guest['room_number']?.toString();
          final bookingNo = g['booking_number']?.toString() ?? g['booking_id']?.toString();
          final kycStatus = g['kyc_status']?.toString() ?? guest['kyc_status']?.toString() ?? '';
          final idProofType = g['id_proof_type']?.toString() ?? guest['id_proof_type']?.toString() ?? '';
          final nationality = g['nationality']?.toString() ?? guest['nationality']?.toString() ?? '';
          final module = g['module_type']?.toString() ?? g['module']?.toString() ?? '';
          final outletName = g['outlet_name']?.toString() ?? g['outlet']?['name']?.toString() ?? '';

          final kycComplete = kycStatus.toLowerCase() == 'complete';

          return Card(
            margin: const EdgeInsets.symmetric(vertical: 4),
            child: Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      CircleAvatar(
                        backgroundColor: _moduleColor(module).withOpacity(0.2),
                        radius: 20,
                        child: Text(
                          name.isNotEmpty ? name[0].toUpperCase() : '?',
                          style: TextStyle(
                            color: _moduleColor(module),
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              name,
                              style: const TextStyle(
                                color: MistralColors.ink,
                                fontWeight: FontWeight.w600,
                                fontSize: 15,
                              ),
                            ),
                            if (roomNo != null || bookingNo != null)
                              Text(
                                [
                                  if (roomNo != null) 'Room $roomNo',
                                  if (bookingNo != null) 'Booking #$bookingNo',
                                ].join('  \u2022  '),
                                style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                              ),
                          ],
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: kycComplete
                              ? MistralColors.green.withOpacity(0.15)
                              : MistralColors.orange.withOpacity(0.15),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Icon(
                              kycComplete ? Icons.check_circle : Icons.warning_amber_rounded,
                              size: 14,
                              color: kycComplete ? MistralColors.green : MistralColors.orange,
                            ),
                            const SizedBox(width: 4),
                            Text(
                              kycComplete ? 'KYC Done' : 'KYC Pending',
                              style: TextStyle(
                                color: kycComplete ? MistralColors.green : MistralColors.orange,
                                fontSize: 11,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Wrap(
                    spacing: 12,
                    runSpacing: 4,
                    children: [
                      if (idProofType.isNotEmpty)
                        _tag('ID: $idProofType'),
                      if (nationality.isNotEmpty)
                        _tag('Nationality: $nationality'),
                      if (module.isNotEmpty) ...[
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                          decoration: BoxDecoration(
                            color: _moduleColor(module).withOpacity(0.12),
                            borderRadius: BorderRadius.circular(6),
                          ),
                          child: Text(
                            _moduleLabel(module),
                            style: TextStyle(
                              color: _moduleColor(module),
                              fontSize: 10,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                        if (outletName.isNotEmpty)
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                            decoration: BoxDecoration(
                              color: MistralColors.steel950.withOpacity(0.12),
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Text(
                              outletName,
                              style: const TextStyle(
                                color: MistralColors.steel950,
                                fontSize: 10,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                      ],
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _tag(String text) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
      decoration: BoxDecoration(
        color: MistralColors.bgSoft,
        borderRadius: BorderRadius.circular(6),
        border: Border.all(color: MistralColors.line),
      ),
      child: Text(
        text,
        style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 10),
      ),
    );
  }
}
