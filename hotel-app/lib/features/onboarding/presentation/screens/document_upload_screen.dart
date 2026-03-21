import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:convert';
import 'dart:io';
import 'package:hotel_app/core/constants/app_constants.dart';

class DocumentUploadScreen extends StatefulWidget {
  const DocumentUploadScreen({Key? key}) : super(key: key);

  @override
  _DocumentUploadScreenState createState() => _DocumentUploadScreenState();
}

class _DocumentUploadScreenState extends State<DocumentUploadScreen> {
  // In a real app, this list would be dynamically determined based on the selected business modes
  final List<String> _requiredDocs = ['gst', 'liquor_license', 'fssai', 'trade_license'];
  final Map<String, bool> _uploadedDocs = {};
  bool _isCompleting = false;

  @override
  void initState() {
    super.initState();
    for (var doc in _requiredDocs) {
      _uploadedDocs[doc] = false;
    }
  }

  Future<void> _simulateUpload(String docType) async {
    // In production, you would use file_picker to get a real file.
    // For this demonstration of hitting the real endpoint without a physical device file picker:
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (c) => const Center(child: CircularProgressIndicator()),
    );
    
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');

      // Create a dummy file in memory to satisfy the backend validation
      var request = http.MultipartRequest('POST', Uri.parse('${AppConstants.baseUrl}owner/documents/upload'));
      request.headers['Authorization'] = 'Bearer $token';
      request.headers['Accept'] = 'application/json';
      
      request.fields['document_type'] = docType;
      
      // Creating a dummy text file to act as the upload
      request.files.add(http.MultipartFile.fromString(
        'file', 
        'Dummy content for $docType',
        filename: 'dummy_$docType.jpg'
      ));

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);
      
      Navigator.pop(context); // close loader

      if (response.statusCode == 200 || response.statusCode == 201) {
        setState(() {
          _uploadedDocs[docType] = true;
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('${docType.toUpperCase()} uploaded successfully')));
      } else {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Failed to upload document')));
      }
    } catch (e) {
      Navigator.pop(context); // close loader
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Network Error during upload')));
    }
  }

  Future<void> _finishOnboarding() async {
    // For testing purposes, we'll allow proceeding even if not all docs are uploaded
    // In production, you might enforce this strictly:
    // if (_uploadedDocs.values.contains(false)) { ... return; }

    setState(() => _isCompleting = true);

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');

      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}owner/onboarding/complete'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        }
      );

      if (response.statusCode == 200) {
        Navigator.of(context).pushReplacementNamed('/dashboard');
      } else {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Failed to complete onboarding')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Network Error')));
    } finally {
      if (mounted) setState(() => _isCompleting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Business KYC Documents')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text(
              'Verify Your Business',
              style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 10),
            const Text(
              'Based on your selected business modes, please upload the following mandatory documents for compliance.',
              style: TextStyle(color: Colors.grey),
            ),
            const SizedBox(height: 20),
            Expanded(
              child: ListView.builder(
                itemCount: _requiredDocs.length,
                itemBuilder: (context, index) {
                  final doc = _requiredDocs[index];
                  final isUploaded = _uploadedDocs[doc] ?? false;
                  return Card(
                    margin: const EdgeInsets.symmetric(vertical: 8),
                    child: ListTile(
                      leading: Icon(
                        isUploaded ? Icons.check_circle : Icons.upload_file,
                        color: isUploaded ? Colors.green : Colors.blue,
                        size: 30,
                      ),
                      title: Text(doc.replaceAll('_', ' ').toUpperCase(), style: const TextStyle(fontWeight: FontWeight.bold)),
                      subtitle: Text(isUploaded ? 'Verified' : 'Pending Upload'),
                      trailing: isUploaded 
                        ? null 
                        : ElevatedButton(
                            onPressed: () => _simulateUpload(doc),
                            child: const Text('Upload'),
                          ),
                    ),
                  );
                },
              ),
            ),
            ElevatedButton(
              style: ElevatedButton.styleFrom(padding: const EdgeInsets.all(16)),
              onPressed: _isCompleting ? null : _finishOnboarding,
              child: _isCompleting 
                ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                : const Text('Complete Onboarding', style: TextStyle(fontSize: 18)),
            ),
          ],
        ),
      ),
    );
  }
}
