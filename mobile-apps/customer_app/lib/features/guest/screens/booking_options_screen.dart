import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'banquet_venues_screen.dart';

class BookingOptionsScreen extends StatelessWidget {
  const BookingOptionsScreen({super.key});

  Widget _buildOptionCard(BuildContext context, String title, String subtitle, IconData icon, Color color, VoidCallback onTap) {
    return Card(
      elevation: 4,
      margin: const EdgeInsets.symmetric(vertical: 10, horizontal: 16),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(15),
        child: Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(15),
            gradient: LinearGradient(
              colors: [color.withValues(alpha: 0.8), color],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
          ),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: const BoxDecoration(
                  color: MistralColors.line,
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, color: MistralColors.ink, size: 40),
              ),
              const SizedBox(width: 20),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: const TextStyle(color: MistralColors.ink, fontSize: 22, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 5),
                    Text(subtitle, style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
                  ],
                ),
              ),
              const Icon(Icons.arrow_forward_ios, color: MistralColors.ink, size: 20),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(AppStrings.t(context, 'booking.my_bookings'),
            style: const TextStyle(color: MistralColors.ink2, fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        iconTheme: const IconThemeData(color: MistralColors.ink2),
      ),
      body: ListView(
        physics: const BouncingScrollPhysics(),
        children: [
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Text(AppStrings.t(context, 'home.what_to_book'),
                style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w800, color: MistralColors.ink2)),
          ),
          _buildOptionCard(
            context,
            AppStrings.t(context, 'home.hotel'),
            AppStrings.t(context, 'home.hotel_sub'),
            Icons.hotel,
            MistralColors.sky,
            () => context.push('/guest/search'),
          ),
          _buildOptionCard(
            context,
            AppStrings.t(context, 'home.resort'),
            AppStrings.t(context, 'home.resort_sub'),
            Icons.pool,
            MistralColors.mint,
            () => context.push('/guest/resorts'),
          ),
          _buildOptionCard(
            context,
            AppStrings.t(context, 'home.banquet'),
            AppStrings.t(context, 'home.banquet_sub'),
            Icons.celebration,
            MistralColors.sky,
            // Land on the venue browse screen first — picking a real venue
            // gives BanquetBookingScreen a populated map. The previous
            // `BanquetBookingScreen(venue: {})` shortcut couldn't book anything
            // because venue_id was missing.
            () => Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => const BanquetVenuesScreen()),
            ),
          ),
        ],
      ),
    );
  }
}
