import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class WebsiteFaqsScreen extends StatefulWidget {
  const WebsiteFaqsScreen({super.key});

  @override
  State<WebsiteFaqsScreen> createState() => _WebsiteFaqsScreenState();
}

class _WebsiteFaqsScreenState extends State<WebsiteFaqsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _faqs = [];

  @override
  void initState() {
    super.initState();
    _fetchFaqs();
  }

  Future<void> _fetchFaqs() async {
    try {
      final response = await _api.get('/website/faqs');
      if (mounted) {
        setState(() {
          _faqs = response['faqs'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showFaqForm({dynamic faq}) {
    final questionController = TextEditingController(text: faq?['question']);
    final answerController = TextEditingController(text: faq?['answer']);
    final positionController = TextEditingController(text: faq?['position']?.toString() ?? '0');
    bool isActive = faq?['is_active'] == 1 || faq == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(faq == null ? 'Add FAQ' : 'Edit FAQ'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: questionController,
                      decoration: const InputDecoration(labelText: 'Question', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: answerController,
                      maxLines: 4,
                      decoration: const InputDecoration(labelText: 'Answer', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: positionController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Sort Position', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Active Status'),
                      value: isActive,
                      onChanged: (val) => setDialogState(() => isActive = val),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    try {
                      final endpoint = faq == null 
                          ? '/website/faqs/store' 
                          : '/website/faqs/update/${faq['id']}';
                      await _api.post(endpoint, {
                        'question': questionController.text,
                        'answer': answerController.text,
                        'position': positionController.text,
                        if (isActive) 'is_active': '1',
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchFaqs();
                      }
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: const Text('Save'),
                ),
              ],
            );
          }
        );
      },
    );
  }

  void _deleteFaq(int id) async {
    try {
      await _api.post('/website/faqs/delete/$id', {});
      _fetchFaqs();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showFaqForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage FAQs', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _faqs.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final faq = _faqs[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: faq['is_active'] == 1 ? MistralColors.sky : MistralColors.line,
                        child: Icon(Icons.help_outline, color: faq['is_active'] == 1 ? MistralColors.blue : MistralColors.muted),
                      ),
                      title: Text(faq['question'] ?? 'No Question'),
                      subtitle: Text(faq['answer'] ?? 'No Answer', maxLines: 2, overflow: TextOverflow.ellipsis),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit, color: MistralColors.blue),
                            onPressed: () => _showFaqForm(faq: faq),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: MistralColors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Are you sure you want to delete this FAQ?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deleteFaq(faq['id']);
                                      },
                                      child: const Text('Delete', style: TextStyle(color: MistralColors.red)),
                                    ),
                                  ],
                                ),
                              );
                            },
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
