import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:shared_core/core/widgets/glass_container.dart';
import 'package:shared_core/core/services/log_service.dart';

class SystemLogsScreen extends StatefulWidget {
  const SystemLogsScreen({super.key});

  @override
  State<SystemLogsScreen> createState() => _SystemLogsScreenState();
}

class _SystemLogsScreenState extends State<SystemLogsScreen> {
  List<LogEntry> _logs = [];
  List<LogEntry> _filteredLogs = [];
  bool _isLoading = true;
  String _selectedLevel = 'All';
  String _searchQuery = '';
  final TextEditingController _searchController = TextEditingController();
  final ScrollController _scrollController = ScrollController();

  @override
  void initState() {
    super.initState();
    _loadLogs();
  }

  @override
  void dispose() {
    _searchController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  Future<void> _loadLogs() async {
    setState(() => _isLoading = true);
    try {
      final rawLogs = await LogService.instance.getLogs();
      // Split logs by separator
      final blocks = rawLogs.split('----------------------------------------\n');
      final List<LogEntry> parsedLogs = [];
      for (final block in blocks) {
        if (block.trim().isEmpty || block.contains('=== BACKUP LOGS') || block.contains('=== CURRENT LOGS')) {
          continue;
        }
        parsedLogs.add(LogEntry.parse(block));
      }
      // Show newest first
      setState(() {
        _logs = parsedLogs.reversed.toList();
        _filterLogs();
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to load logs: $e'), backgroundColor: MistralColors.red),
        );
      }
    }
  }

  void _filterLogs() {
    setState(() {
      _filteredLogs = _logs.where((log) {
        final matchesLevel = _selectedLevel == 'All' || log.level.toUpperCase() == _selectedLevel.toUpperCase();
        final matchesSearch = _searchQuery.isEmpty ||
            log.message.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            log.tag.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            log.screen.toLowerCase().contains(_searchQuery.toLowerCase());
        return matchesLevel && matchesSearch;
      }).toList();
    });
  }

  Future<void> _copyToClipboard() async {
    final rawLogs = await LogService.instance.getLogs();
    await Clipboard.setData(ClipboardData(text: rawLogs));
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('All logs copied to clipboard'),
          backgroundColor: MistralColors.steel950,
        ),
      );
    }
  }

  Future<void> _confirmClearLogs() async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Clear All Logs?', style: TextStyle(color: MistralColors.ink)),
        content: const Text(
          'This will permanently delete all diagnostic logs from the device. This action cannot be undone.',
          style: TextStyle(color: MistralColors.muted),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Cancel', style: TextStyle(color: MistralColors.muted)),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Clear', style: TextStyle(color: MistralColors.ink)),
          ),
        ],
      ),
    );

    if (confirm == true) {
      await LogService.instance.clearLogs();
      await _loadLogs();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Logs cleared successfully'), backgroundColor: MistralColors.green),
        );
      }
    }
  }

  Color _getLevelColor(String level) {
    switch (level.toUpperCase()) {
      case 'ERROR':
        return MistralColors.red; // Neon red
      case 'WARNING':
        return MistralColors.yellow; // Orange
      case 'NAVIGATION':
        return MistralColors.blue; // Blue
      case 'INFO':
      default:
        return MistralColors.green; // Emerald Green
    }
  }

  Widget _buildFilterChip(String label) {
    final isSelected = _selectedLevel == label;
    return GestureDetector(
      onTap: () {
        setState(() {
          _selectedLevel = label;
          _filterLogs();
        });
      },
      child: Container(
        margin: const EdgeInsets.only(right: 8),
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? MistralColors.steel950 : MistralColors.bgSoft,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(
            color: isSelected ? MistralColors.sky : MistralColors.line,
            width: 1,
          ),
        ),
        child: Text(
          label,
          style: TextStyle(
            color: isSelected ? Colors.white : MistralColors.muted,
            fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
            fontSize: 12,
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0F0F1A), // Dark space theme background
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Header
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'System Diagnostic Logs',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 24,
                          fontWeight: FontWeight.bold,
                          letterSpacing: 0.5,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        'Device diagnostic tracking system',
                        style: TextStyle(color: MistralColors.ink.withOpacity(0.5), fontSize: 13),
                      ),
                    ],
                  ),
                  Row(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.refresh_rounded, color: MistralColors.muted),
                        tooltip: 'Refresh Logs',
                        onPressed: _loadLogs,
                      ),
                      IconButton(
                        icon: const Icon(Icons.copy_all_rounded, color: MistralColors.muted),
                        tooltip: 'Copy All Logs',
                        onPressed: _copyToClipboard,
                      ),
                      IconButton(
                        icon: const Icon(Icons.delete_forever_rounded, color: MistralColors.red),
                        tooltip: 'Clear Logs',
                        onPressed: _confirmClearLogs,
                      ),
                    ],
                  )
                ],
              ),
              const SizedBox(height: 16),

              // Search bar
              GlassContainer(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                child: TextField(
                  controller: _searchController,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: InputDecoration(
                    hintText: 'Search logs (message, tag, screen)...',
                    hintStyle: TextStyle(color: MistralColors.ink.withOpacity(0.3)),
                    prefixIcon: Icon(Icons.search, color: Colors.white.withOpacity(0.5)),
                    border: InputBorder.none,
                    suffixIcon: _searchQuery.isNotEmpty
                        ? IconButton(
                            icon: const Icon(Icons.clear, color: MistralColors.muted),
                            onPressed: () {
                              _searchController.clear();
                              setState(() {
                                _searchQuery = '';
                                _filterLogs();
                              });
                            },
                          )
                        : null,
                  ),
                  onChanged: (val) {
                    setState(() {
                      _searchQuery = val;
                      _filterLogs();
                    });
                  },
                ),
              ),
              const SizedBox(height: 12),

              // Filter Chips
              SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  children: [
                    _buildFilterChip('All'),
                    _buildFilterChip('ERROR'),
                    _buildFilterChip('WARNING'),
                    _buildFilterChip('INFO'),
                    _buildFilterChip('NAVIGATION'),
                  ],
                ),
              ),
              const SizedBox(height: 16),

              // Logs Count
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    'Showing ${_filteredLogs.length} of ${_logs.length} logs',
                    style: TextStyle(color: MistralColors.ink.withOpacity(0.4), fontSize: 12),
                  ),
                  if (_filteredLogs.isNotEmpty)
                    GestureDetector(
                      onTap: () {
                        if (_scrollController.hasClients) {
                          _scrollController.animateTo(
                            _scrollController.position.maxScrollExtent,
                            duration: const Duration(milliseconds: 500),
                            curve: Curves.easeOut,
                          );
                        }
                      },
                      child: Text(
                        'Scroll to bottom',
                        style: TextStyle(color: MistralColors.steel950.withOpacity(0.8), fontSize: 12),
                      ),
                    ),
                ],
              ),
              const SizedBox(height: 8),

              // Logs List
              Expanded(
                child: _isLoading
                    ? const Center(child: CircularProgressIndicator(color: MistralColors.steel950))
                    : _filteredLogs.isEmpty
                        ? Center(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.terminal_rounded, size: 64, color: MistralColors.line),
                                const SizedBox(height: 16),
                                Text(
                                  'No matching logs found',
                                  style: TextStyle(color: MistralColors.ink.withOpacity(0.3), fontSize: 16),
                                ),
                              ],
                            ),
                          )
                        : ListView.builder(
                            controller: _scrollController,
                            itemCount: _filteredLogs.length,
                            itemBuilder: (context, index) {
                              final log = _filteredLogs[index];
                              return _buildLogCard(log);
                            },
                          ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildLogCard(LogEntry log) {
    final levelColor = _getLevelColor(log.level);
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.02),
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: levelColor.withOpacity(0.2), width: 1),
      ),
      child: Theme(
        data: Theme.of(context).copyWith(dividerColor: Colors.transparent),
        child: ExpansionTile(
          collapsedShape: const RoundedRectangleBorder(borderRadius: BorderRadius.all(Radius.circular(12))),
          shape: const RoundedRectangleBorder(borderRadius: BorderRadius.all(Radius.circular(12))),
          backgroundColor: MistralColors.surface.withOpacity(0.01),
          leading: Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
            decoration: BoxDecoration(
              color: levelColor.withOpacity(0.15),
              borderRadius: BorderRadius.circular(6),
              border: Border.all(color: levelColor.withOpacity(0.3), width: 1),
            ),
            child: Text(
              log.level.toUpperCase(),
              style: TextStyle(color: levelColor, fontSize: 10, fontWeight: FontWeight.bold, letterSpacing: 0.5),
            ),
          ),
          title: Text(
            log.message.split('\n').first,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
            style: const TextStyle(color: MistralColors.ink, fontSize: 14, fontWeight: FontWeight.w500),
          ),
          subtitle: Padding(
            padding: const EdgeInsets.only(top: 4.0),
            child: Row(
              children: [
                Icon(Icons.access_time_rounded, size: 12, color: Colors.white.withOpacity(0.3)),
                const SizedBox(width: 4),
                Text(
                  log.timestamp.length > 19 ? log.timestamp.substring(11, 19) : log.timestamp,
                  style: TextStyle(color: MistralColors.ink.withOpacity(0.3), fontSize: 11),
                ),
                const SizedBox(width: 12),
                Icon(Icons.label_outline_rounded, size: 12, color: Colors.white.withOpacity(0.3)),
                const SizedBox(width: 4),
                Text(
                  log.tag,
                  style: TextStyle(color: MistralColors.ink.withOpacity(0.3), fontSize: 11),
                ),
                if (log.screen.isNotEmpty && log.screen != 'Unknown') ...[
                  const SizedBox(width: 12),
                  Icon(Icons.screenshot_monitor_rounded, size: 12, color: Colors.white.withOpacity(0.3)),
                  const SizedBox(width: 4),
                  Text(
                    log.screen,
                    style: TextStyle(color: MistralColors.ink.withOpacity(0.3), fontSize: 11),
                  ),
                ],
              ],
            ),
          ),
          children: [
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: MistralColors.ink.withOpacity(0.3),
                borderRadius: const BorderRadius.only(bottomLeft: Radius.circular(12), bottomRight: Radius.circular(12)),
              ),
              child: SelectableText(
                'Timestamp: ${log.timestamp}\n'
                'Level: ${log.level}\n'
                'Tag: ${log.tag}\n'
                'Screen/Context: ${log.screen}\n\n'
                'Content:\n${log.message}',
                style: TextStyle(
                  fontFamily: 'Courier',
                  fontSize: 12,
                  color: Colors.white.withOpacity(0.85),
                  height: 1.4,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class LogEntry {
  final String timestamp;
  final String level;
  final String tag;
  final String screen;
  final String message;

  LogEntry({
    required this.timestamp,
    required this.level,
    required this.tag,
    required this.screen,
    required this.message,
  });

  factory LogEntry.parse(String rawBlock) {
    final lines = rawBlock.trim().split('\n');
    if (lines.isEmpty) {
      return LogEntry(timestamp: '', level: 'INFO', tag: 'RAW', screen: '', message: rawBlock);
    }
    final metaLine = lines[0];
    final regExp = RegExp(r'^₹[(.*?)₹] ₹[(.*?)₹] ₹[(.*?)₹] ₹[Screen: (.*?)₹]$');
    final match = regExp.firstMatch(metaLine);
    if (match != null) {
      final timestamp = match.group(1) ?? '';
      final level = match.group(2) ?? '';
      final tag = match.group(3) ?? '';
      final screen = match.group(4) ?? '';
      final message = lines.skip(1).join('\n');
      return LogEntry(timestamp: timestamp, level: level, tag: tag, screen: screen, message: message);
    }
    
    return LogEntry(timestamp: '', level: 'INFO', tag: 'RAW', screen: '', message: rawBlock);
  }
}
