import 'package:flutter/material.dart';
import 'package:shared_core/core/constants/indian_states.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';

/// Edits the guest profile by POSTing to `/api/profile-setting`.
/// Validated backend fields (from `Api/UserController::submitProfile`):
///   firstname (required), lastname (required), address, city, state, zip.
class GuestProfileEditScreen extends StatefulWidget {
  final Map<String, dynamic> user;
  const GuestProfileEditScreen({super.key, required this.user});

  @override
  State<GuestProfileEditScreen> createState() => _GuestProfileEditScreenState();
}

class _GuestProfileEditScreenState extends State<GuestProfileEditScreen> {
  final ApiClient _api = ApiClient();
  late final TextEditingController _firstName;
  late final TextEditingController _lastName;
  late final TextEditingController _address;
  late final TextEditingController _city;
  late final TextEditingController _state;
  late final TextEditingController _zip;
  String? _selectedState;
  bool _saving = false;
  String? _error;

  @override
  void initState() {
    super.initState();
    _firstName = TextEditingController(text: widget.user['firstname']?.toString() ?? '');
    _lastName = TextEditingController(text: widget.user['lastname']?.toString() ?? '');
    _address = TextEditingController(text: widget.user['address']?.toString() ?? '');
    _city = TextEditingController(text: widget.user['city']?.toString() ?? '');
    final currentState = widget.user['state']?.toString() ?? '';
    _state = TextEditingController(text: currentState);
    _zip = TextEditingController(text: widget.user['zip']?.toString() ?? '');

    // Match state with Indian states list
    final match = kIndianStates.where((s) =>
        s.name.toLowerCase() == currentState.toLowerCase() ||
        s.code == currentState).firstOrNull;
    if (match != null) {
      _selectedState = match.name;
    } else if (currentState.isNotEmpty) {
      _selectedState = currentState;
    }
  }

  @override
  void dispose() {
    _firstName.dispose();
    _lastName.dispose();
    _address.dispose();
    _city.dispose();
    _state.dispose();
    _zip.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    if (_firstName.text.trim().isEmpty || _lastName.text.trim().isEmpty) {
      setState(() => _error = AppStrings.t(context, 'profile.required_names'));
      return;
    }
    setState(() {
      _saving = true;
      _error = null;
    });
    try {
      await _api.postRaw('/api/profile-setting', {
        'firstname': _firstName.text.trim(),
        'lastname': _lastName.text.trim(),
        'address': _address.text.trim(),
        'city': _city.text.trim(),
        'state': _state.text.trim(),
        'zip': _zip.text.trim(),
      });
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(AppStrings.t(context, 'profile.updated_snack')),
          backgroundColor: MistralColors.green,
        ),
      );
      Navigator.pop(context, true);
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _saving = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(AppStrings.t(context, 'profile.edit_profile'))),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              if (_error != null)
                Container(
                  padding: const EdgeInsets.all(12),
                  color: MistralColors.errorTint,
                  child: Text(_error!, style: const TextStyle(color: MistralColors.red)),
                ),
              if (_error != null) const SizedBox(height: 12),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: _firstName,
                      decoration: InputDecoration(
                        labelText: '${AppStrings.t(context, 'profile.first_name')} *',
                        border: const OutlineInputBorder(),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: TextField(
                      controller: _lastName,
                      decoration: InputDecoration(
                        labelText: '${AppStrings.t(context, 'profile.last_name')} *',
                        border: const OutlineInputBorder(),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _address,
                decoration: InputDecoration(
                  labelText: AppStrings.t(context, 'profile.address'),
                  border: const OutlineInputBorder(),
                ),
                maxLines: 2,
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: _city,
                      decoration: InputDecoration(
                        labelText: AppStrings.t(context, 'profile.city'),
                        border: const OutlineInputBorder(),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: DropdownButtonFormField<String>(
                      value: _selectedState,
                      isExpanded: true,
                      decoration: InputDecoration(
                        labelText: AppStrings.t(context, 'profile.state'),
                        contentPadding: const EdgeInsets.symmetric(horizontal: 10, vertical: 12),
                        border: const OutlineInputBorder(),
                      ),
                      hint: const Text('Select State', style: TextStyle(fontSize: 13)),
                      items: kIndianStates.map((s) {
                        return DropdownMenuItem<String>(
                          value: s.name,
                          child: Text(s.name, overflow: TextOverflow.ellipsis, style: const TextStyle(fontSize: 13)),
                        );
                      }).toList(),
                      onChanged: (val) {
                        setState(() {
                          _selectedState = val;
                          _state.text = val ?? '';
                        });
                      },
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _zip,
                keyboardType: TextInputType.number,
                decoration: InputDecoration(
                  labelText: AppStrings.t(context, 'profile.pin_code'),
                  border: const OutlineInputBorder(),
                ),
              ),
              const SizedBox(height: 20),
              ElevatedButton(
                onPressed: _saving ? null : _save,
                child: _saving
                    ? const SizedBox(
                        width: 18,
                        height: 18,
                        child: CircularProgressIndicator(strokeWidth: 2),
                      )
                    : Text(AppStrings.t(context, 'common.save')),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
