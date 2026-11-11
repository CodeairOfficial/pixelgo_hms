import 'package:flutter/material.dart';
import 'discovery/home_feed_screen.dart';
import 'guest_search_screen.dart';
import 'guest_bookings_screen.dart';
import 'saved_screen.dart';
import 'guest_profile_screen.dart';

/// Guest shell: 5 tabs per the marketplace R&D spec §3.2 —
/// Home, Search, Bookings, Saved, Profile. Home is the rebuilt
/// HomeFeedScreen (real data only); Saved is an honest empty state
/// until a wishlist API exists.
class GuestMainNavigation extends StatefulWidget {
  const GuestMainNavigation({super.key});

  @override
  State<GuestMainNavigation> createState() => _GuestMainNavigationState();
}

class _GuestMainNavigationState extends State<GuestMainNavigation> {
  int _currentIndex = 0;

  final List<Widget> _screens = [
    const HomeFeedScreen(),
    const GuestSearchScreen(),
    const GuestBookingsScreen(),
    const SavedScreen(),
    const GuestProfileScreen(),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: IndexedStack(
        index: _currentIndex,
        children: _screens,
      ),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _currentIndex,
        onDestinationSelected: (index) {
          setState(() {
            _currentIndex = index;
          });
        },
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.home_outlined),
            selectedIcon: Icon(Icons.home),
            label: 'Home',
          ),
          NavigationDestination(
            icon: Icon(Icons.search_outlined),
            selectedIcon: Icon(Icons.search),
            label: 'Search',
          ),
          NavigationDestination(
            icon: Icon(Icons.book_outlined),
            selectedIcon: Icon(Icons.book),
            label: 'Bookings',
          ),
          NavigationDestination(
            icon: Icon(Icons.bookmark_outline),
            selectedIcon: Icon(Icons.bookmark),
            label: 'Saved',
          ),
          NavigationDestination(
            icon: Icon(Icons.person_outline),
            selectedIcon: Icon(Icons.person),
            label: 'Profile',
          ),
        ],
      ),
    );
  }
}
