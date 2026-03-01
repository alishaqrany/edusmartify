import 'package:flutter/material.dart';

/// Minimal localization delegate for EduSmartify.
/// Will be expanded with full translations in Sprint 1.
class AppLocalizations {
  final Locale locale;
  AppLocalizations(this.locale);

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate =
      _AppLocalizationsDelegate();

  static final Map<String, Map<String, String>> _localizedValues = {
    'ar': {
      'appName': 'إيدو سمارتفاي',
      'login': 'تسجيل الدخول',
      'register': 'إنشاء حساب',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'dashboard': 'لوحة التحكم',
      'courses': 'الدورات',
      'profile': 'الملف الشخصي',
      'logout': 'تسجيل الخروج',
    },
    'en': {
      'appName': 'EduSmartify',
      'login': 'Login',
      'register': 'Register',
      'email': 'Email',
      'password': 'Password',
      'dashboard': 'Dashboard',
      'courses': 'Courses',
      'profile': 'Profile',
      'logout': 'Logout',
    },
  };

  String translate(String key) {
    return _localizedValues[locale.languageCode]?[key] ?? key;
  }
}

class _AppLocalizationsDelegate
    extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) => ['ar', 'en'].contains(locale.languageCode);

  @override
  Future<AppLocalizations> load(Locale locale) async {
    return AppLocalizations(locale);
  }

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}
