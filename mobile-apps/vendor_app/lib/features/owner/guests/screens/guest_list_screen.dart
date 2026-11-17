import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import '../providers/guest_provider.dart';
import 'guest_detail_screen.dart';

class GuestListScreen extends StatefulWidget {
  const GuestListScreen({super.key});

  @override
  State<GuestListScreen> createState() => _GuestListScreenState();
}

class _GuestListScreenState extends State<GuestListScreen> {
  final _searchCtrl = TextEditingController();
  final _scrollCtrl = ScrollController();

  static const _modules = [null, 'hotel', 'restaurant', 'bar', 'banquet', 'resort'];
  static const _moduleLabels = ['All', 'Hotel', 'Restaurant', 'Bar', 'Banquet', 'Resort'];
  static const _statuses = [null, 'active', 'inactive'];
  static const _statusLabels = ['All', 'Active', 'Inactive'];

  int _moduleIdx = 0;
  int _statusIdx = 0;
  String? _selectedOutletId;

  @override
  void initState() {
    super.initState();
    _scrollCtrl.addListener(_onScroll);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final p = context.read<GuestProvider>();
      p.loadGuests();
      p.loadOutlets(module: 'hotel');
    });
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    _scrollCtrl.dispose();
    super.dispose();
  }

  void _onScroll() {
    if (_scrollCtrl.position.pixels >= _scrollCtrl.position.maxScrollExtent - 200) {
      context.read<GuestProvider>().loadMoreGuests();
    }
  }

  void _applyFilters() {
    context.read<GuestProvider>().setFilters(
      search: _searchCtrl.text.trim(),
      moduleType: _modules[_moduleIdx],
      outletId: _selectedOutletId,
      status: _statuses[_statusIdx],
    );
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Guest Management'),
        actions: [
          Consumer<GuestProvider>(
            builder: (_, p, __) => IconButton(
              icon: p.exporting
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Icon(Icons.file_download_outlined),
              tooltip: 'Export CSV',
              onPressed: p.exporting ? null : () {
                p.exportCsv();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('CSV export initiated')),
                );
              },
            ),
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
                child: Row(
                  children: [
                    Expanded(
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
                    const SizedBox(width: 8),
                    Expanded(
                      child: DropdownButtonFormField<int>(
                        value: _statusIdx,
                        isExpanded: true,
                        decoration: const InputDecoration(
                          contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                          border: OutlineInputBorder(),
                          labelText: 'Status',
                        ),
                        items: List.generate(
                          _statusLabels.length,
                          (i) => DropdownMenuItem<int>(
                            value: i,
                            child: Text(_statusLabels[i]),
                          ),
                        ),
                        onChanged: (v) {
                          setState(() => _statusIdx = v ?? 0);
                          _applyFilters();
                        },
                      ),
                    ),
                  ],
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
    if (p.guestListLoading && p.guests.isEmpty) {
      return const Center(child: CircularProgressIndicator());
    }

    if (p.guestListError != null && p.guests.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
              const SizedBox(height: 12),
              const Text(
                'Could not load guests',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                p.guestListError ?? '',
                textAlign: TextAlign.center,
                style: const TextStyle(color: MistralColors.muted, fontSize: 12),
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: () => p.refreshGuests(),
                icon: const Icon(Icons.refresh),
                label: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    if (p.guests.isEmpty) {
      return RefreshIndicator(
        onRefresh: () => p.refreshGuests(),
        child: ListView(
          children: [
            SizedBox(height: MediaQuery.of(context).size.height * 0.25),
            const Center(
              child: Padding(
                padding: EdgeInsets.all(24),
                child: Text(
                  'No guests found.',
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
      onRefresh: () => p.refreshGuests(),
      child: ListView.builder(
        controller: _scrollCtrl,
        itemCount: p.guests.length + (p.guestHasMore ? 1 : 0),
        itemBuilder: (context, index) {
          if (index >= p.guests.length) {
            return Padding(
              padding: const EdgeInsets.all(16),
              child: Center(
                child: p.guestListPaging
                    ? const CircularProgressIndicator()
                    : OutlinedButton(
                        onPressed: () => p.loadMoreGuests(),
                        child: const Text('Load more'),
                      ),
              ),
            );
          }

          final g = p.guests[index];
          final name = g['name']?.toString() ?? g['username']?.toString() ?? 'N/A';
          final email = g['email']?.toString() ?? '';
          final module = g['module_type']?.toString() ?? g['module']?.toString() ?? '';
          final outletName = g['outlet_name']?.toString() ?? g['outlet']?['name']?.toString() ?? '';
          final bookingsCount = g['bookings_count']?.toString() ?? g['total_bookings']?.toString() ?? '0';
          final active = GuestProvider.isActive(g['is_active']);

          return Card(
            margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
            child: InkWell(
              borderRadius: BorderRadius.circular(12),
              onTap: () {
                final id = g['id'];
                if (id != null) {
                  final guestId = id is int ? id : int.tryParse(id.toString()) ?? 0;
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (_) => ChangeNotifierProvider.value(
                        value: p,
                        child: GuestDetailScreen(guestId: guestId),
                      ),
                    ),
                  );
                }
              },
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        CircleAvatar(
                          backgroundColor: _moduleColor(module).withOpacity(0.2),
                          child: Text(
                            name.isNotEmpty ? name[0].toUpperCase() : '?',
                            style: TextStyle(color: _moduleColor(module)),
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
                                  color: Colors.white,
                                  fontWeight: FontWeight.w600,
                                  fontSize: 16,
                                ),
                              ),
                              if (email.isNotEmpty)
                                Text(
                                  email,
                                  style: const TextStyle(color: MistralColors.muted, fontSize: 13),
                                ),
                            ],
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                          decoration: BoxDecoration(
                            color: _moduleColor(module).withOpacity(0.15),
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            _moduleLabel(module),
                            style: TextStyle(
                              color: _moduleColor(module),
                              fontSize: 11,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        if (outletName.isNotEmpty) ...[
                          Icon(Icons.store, size: 14, color: Colors.white.withOpacity(0.5)),
                          const SizedBox(width: 4),
                          Expanded(
                            child: Text(
                              outletName,
                              style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 12),
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          const SizedBox(width: 12),
                        ],
                        Icon(Icons.book_online, size: 14, color: Colors.white.withOpacity(0.5)),
                        const SizedBox(width: 4),
                        Text(
                          '$bookingsCount bookings',
                          style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 12),
                        ),
                        const Spacer(),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                          decoration: BoxDecoration(
                            color: active
                                ? MistralColors.green.withOpacity(0.15)
                                : MistralColors.red.withOpacity(0.15),
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            active ? 'Active' : 'Inactive',
                            style: TextStyle(
                              color: active ? MistralColors.green : MistralColors.red,
                              fontSize: 11,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }
}
