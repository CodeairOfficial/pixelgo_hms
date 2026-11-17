import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class WebsiteTestimonialsScreen extends StatefulWidget {
  const WebsiteTestimonialsScreen({super.key});

  @override
  State<WebsiteTestimonialsScreen> createState() => _WebsiteTestimonialsScreenState();
}

class _WebsiteTestimonialsScreenState extends State<WebsiteTestimonialsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  bool _loadingMore = false;
  List<dynamic> _testimonials = [];
  int _page = 1;
  bool _hasMore = true;

  @override
  void initState() {
    super.initState();
    _fetchTestimonials();
  }

  Future<void> _fetchTestimonials({bool refresh = false}) async {
    if (_loadingMore) return;
    if (refresh) {
      _page = 1;
      _hasMore = true;
    }
    if (!_hasMore) return;
    try {
      if (!refresh && !_isLoading) setState(() => _loadingMore = true);
      final response = await _api.get('/website/testimonials?page=$_page');
      final next = response['testimonials']?['data'] ?? response['testimonials'] ?? [];
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _testimonials = next;
          } else {
            _testimonials.addAll(next);
          }
          final lastPage = response['testimonials']?['last_page'];
          if (lastPage is int) {
            _hasMore = _page < lastPage;
          } else {
            _hasMore = next.isNotEmpty;
          }
          _page += 1;
          _isLoading = false;
          _loadingMore = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _loadingMore = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showTestimonialForm({dynamic testimonial}) {
    final guestNameController = TextEditingController(text: testimonial?['guest_name']);
    final guestEmailController = TextEditingController(text: testimonial?['guest_email']);
    final titleController = TextEditingController(text: testimonial?['title']);
    final reviewTextController = TextEditingController(text: testimonial?['review_text']);
    double rating = (testimonial?['rating'] ?? 5).toDouble();
    bool isApproved = testimonial?['is_approved'] == 1 || testimonial?['is_approved'] == true;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(testimonial == null ? 'Add Testimonial' : 'Edit Testimonial'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: guestNameController,
                      decoration: const InputDecoration(labelText: 'Guest Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: guestEmailController,
                      decoration: const InputDecoration(labelText: 'Guest Email (Optional)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: titleController,
                      decoration: const InputDecoration(labelText: 'Review Title', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Rating: \${rating.toInt()} Stars'),
                        Slider(
                          value: rating,
                          min: 1,
                          max: 5,
                          divisions: 4,
                          label: rating.round().toString(),
                          onChanged: (val) => setDialogState(() => rating = val),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: reviewTextController,
                      maxLines: 4,
                      decoration: const InputDecoration(labelText: 'Review Text', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Approved Status'),
                      value: isApproved,
                      onChanged: (val) => setDialogState(() => isApproved = val),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    try {
                      final endpoint = testimonial == null 
                          ? '/website/testimonials/store' 
                          : '/website/testimonials/update/${testimonial['id']}';
                      final payload = <String, dynamic>{
                        'guest_name': guestNameController.text,
                        'guest_email': guestEmailController.text.trim().isEmpty ? null : guestEmailController.text.trim(),
                        'title': titleController.text,
                        'rating': rating.toInt(),
                        'review_text': reviewTextController.text,
                        if (isApproved) 'is_approved': '1',
                      };
                      await _api.post(endpoint, payload);
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchTestimonials(refresh: true);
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

  void _deleteTestimonial(int id) async {
    try {
      await _api.post('/website/testimonials/delete/$id', {});
      _fetchTestimonials(refresh: true);
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  void _toggleApproval(int id) async {
    try {
      await _api.post('/website/testimonials/approve/$id', {});
      _fetchTestimonials(refresh: true);
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showTestimonialForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Testimonials', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: () => _fetchTestimonials(refresh: true),
                  child: ListView.separated(
                    itemCount: _testimonials.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (context, index) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _testimonials.length) {
                        return Padding(
                          padding: const EdgeInsets.all(16),
                          child: Center(
                            child: _loadingMore
                                ? const CircularProgressIndicator()
                                : OutlinedButton(
                                    onPressed: () => _fetchTestimonials(),
                                    child: const Text('Load more'),
                                  ),
                          ),
                        );
                      }
                      final t = _testimonials[index];
                      final isApproved = t['is_approved'] == 1 || t['is_approved'] == true;
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: isApproved ? MistralColors.mint : MistralColors.bgSoft,
                          child: Icon(Icons.comment, color: isApproved ? MistralColors.green : MistralColors.orange),
                        ),
                        title: Text(t['title'] ?? 'No Title'),
                        subtitle: Text("${t['guest_name'] ?? 'Anonymous'} • ${t['rating']} Stars₹n${t['review_text']}"),
                        isThreeLine: true,
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: Icon(isApproved ? Icons.check_circle : Icons.check_circle_outline, color: isApproved ? MistralColors.green : MistralColors.muted),
                              tooltip: isApproved ? 'Unapprove' : 'Approve',
                              onPressed: () => _toggleApproval(t['id']),
                            ),
                            IconButton(
                              icon: const Icon(Icons.edit, color: MistralColors.blue),
                              onPressed: () => _showTestimonialForm(testimonial: t),
                            ),
                            IconButton(
                              icon: const Icon(Icons.delete, color: MistralColors.red),
                              onPressed: () {
                                showDialog(
                                  context: context,
                                  builder: (context) => AlertDialog(
                                    title: const Text('Confirm Deletion'),
                                    content: const Text('Are you sure you want to delete this testimonial?'),
                                    actions: [
                                      TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                      TextButton(
                                        onPressed: () {
                                          Navigator.pop(context);
                                          _deleteTestimonial(t['id']);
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
            ),
          ],
        ),
      ),
    );
  }
}
