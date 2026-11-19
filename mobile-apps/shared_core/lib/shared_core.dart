library shared_core;

export 'core/theme/app_mistral_theme.dart';
export 'core/api/api_client.dart';
export 'core/i18n/app_strings.dart';
export 'core/widgets/state_widgets.dart';
export 'core/widgets/glass_container.dart';
export 'core/widgets/marketplace_action_button.dart';
export 'core/widgets/astryx_components.dart';

/// Legacy test helper
class Calculator {
  int addOne(int value) => value + 1;
}
