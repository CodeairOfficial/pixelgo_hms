import 'package:flutter/foundation.dart';

class ActiveModuleProvider with ChangeNotifier {
  String _activeModule = 'hotel';
  List<String> _availableModules = ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];

  String get activeModule => _activeModule;
  List<String> get availableModules => _availableModules;

  void setModules(List<String> modules, {String? defaultModule}) {
    _availableModules = modules;
    if (defaultModule != null && modules.contains(defaultModule)) {
      _activeModule = defaultModule;
    } else if (modules.isNotEmpty && !modules.contains(_activeModule)) {
      _activeModule = modules.first;
    }
    notifyListeners();
  }

  void switchModule(String module) {
    if (_availableModules.contains(module) && _activeModule != module) {
      _activeModule = module;
      notifyListeners();
    }
  }
}
