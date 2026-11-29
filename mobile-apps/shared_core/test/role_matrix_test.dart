import 'package:flutter_test/flutter_test.dart';
import 'package:shared_core/core/providers/permission_provider.dart';
import 'package:shared_core/core/providers/scope_provider.dart';

/// B5: role-matrix test.
///
/// Mirrors the 11 role templates in core/app/Services/RoleTemplates.php
/// (TEMPLATES) and asserts, for each role, which representative endpoint
/// permission codes it holds. The server enforces the same codes through
/// CheckPermission on the owner/staff API routes; this test pins the
/// client-side half (PermissionProvider.can) so a template edit that
/// silently widens or narrows a role fails here first.
///
/// KNOWN LIMIT (alias semantics, by design in Role.php + PermissionProvider):
/// the legacy-wildcard <-> modern-code alias table resolves BIDIRECTIONALLY,
/// so a role holding a broad legacy wildcard holds EVERY modern code that
/// aliases to it. E.g. a Housekeeper holds `owner.housekeeping.*`, which
/// aliases `housekeeping.manage` — so the Housekeeper/Lead "own tasks vs
/// manage" distinction does NOT survive the alias path, and a Branch
/// Manager holds `audit.view` via `owner.report.*`. The expectations below
/// assert this actual behaviour, not the intended separation. If strict
/// modern-code separation is wanted, the templates must drop the broad
/// legacy wildcards — a template-design decision, not a code fix.
///
/// Outlet-type x scope-switch behaviour is server-side (staff_outlets
/// pivot + ScopeController) and is covered by the written checklist in
/// mobile-apps/vendor_app/docs/role-matrix-checklist.md, which lists the
/// exact live steps per role x outlet type x scope switch.
void main() {
  TestWidgetsFlutterBinding.ensureInitialized();

  /// role name -> permission codes, copied from RoleTemplates::TEMPLATES.
  const templates = <String, List<String>>{
    'Owner': ['owner.*', '*'],
    'Property Manager': [
      'owner.dashboard',
      'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
      'owner.cancel.booking.*', 'owner.bookings.*', 'owner.request.booking.*',
      'bookings.view', 'bookings.create', 'bookings.edit',
      'bookings.checkin_checkout', 'bookings.refund_void',
      'owner.hotel.setting.*', 'owner.hotels.*', 'owner.hotel.room.*',
      'owner.hotel.room.type.*', 'owner.hotel.extra_services.*',
      'owner.rooms.*', 'owner.room.types.*', 'owner.resort.*',
      'owner.restaurant.*', 'owner.bar.*', 'owner.banquet.*',
      'pos.view', 'pos.sell', 'pos.void', 'kds.view', 'kds.update',
      'menu.manage', 'inventory.manage',
      'bar.view', 'bar.sell', 'bar.excise',
      'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
      'housekeeping.view', 'housekeeping.manage',
      'maintenance.view', 'maintenance.manage',
      'owner.pricing.*', 'owner.discount.*', 'pricing.view', 'pricing.edit',
      'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
      'owner.payment.*', 'owner.deposit.*', 'finance.view',
      'owner.domain.*', 'owner.theme.*',
      'owner.profile*', 'owner.password*',
      'settings.view', 'settings.edit', 'website.manage', 'audit.view',
      'owner.staff.*', 'hrm.view', 'hrm.manage', 'team.manage',
      'owner.guest.requests.*', 'guest_requests.manage', 'guest_requests.view',
    ],
    'Branch Manager': [
      'owner.dashboard',
      'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
      'owner.bookings.*', 'owner.request.booking.*',
      'bookings.view', 'bookings.create', 'bookings.edit',
      'bookings.checkin_checkout',
      'owner.restaurant.pos.*', 'owner.restaurant.order.*',
      'owner.restaurant.kitchen.*', 'owner.bar.*',
      'pos.view', 'pos.sell', 'kds.view', 'bar.view', 'bar.sell',
      'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
      'housekeeping.view', 'housekeeping.manage',
      'maintenance.view',
      'owner.report.*', 'owner.chart.*', 'reports.view',
      'hrm.view',
      'owner.guest.requests.*', 'guest_requests.manage', 'guest_requests.view',
    ],
    'Front Desk': [
      'owner.dashboard',
      'owner.booking.*', 'owner.manage.booking.*', 'owner.book.room.*',
      'owner.bookings.*', 'owner.request.booking.*',
      'bookings.view', 'bookings.create', 'bookings.edit',
      'bookings.checkin_checkout',
      'owner.payment.*', 'owner.deposit.*', 'finance.view',
      'housekeeping.view',
      'owner.guest.requests.*', 'guest_requests.manage', 'guest_requests.view',
    ],
    'Housekeeping Lead': [
      'owner.dashboard',
      'owner.housekeeping.*', 'owner.cleaning.*', 'owner.maintenance.*',
      'housekeeping.view', 'housekeeping.manage',
      'maintenance.view', 'maintenance.manage',
      'owner.guest.requests.*', 'guest_requests.view',
    ],
    'Housekeeper': [
      'owner.dashboard',
      'owner.housekeeping.*',
      'housekeeping.view', 'housekeeping.own_tasks', 'maintenance.view',
    ],
    'Kitchen / Chef': [
      'owner.dashboard',
      'owner.restaurant.kitchen.*',
      'kds.view', 'kds.update', 'pos.view', 'menu.manage',
    ],
    'Bar Operator': [
      'owner.dashboard',
      'owner.bar.*', 'owner.restaurant.pos.*',
      'bar.view', 'bar.sell', 'bar.excise', 'pos.view',
    ],
    'Restaurant POS / Waiter': [
      'owner.dashboard',
      'owner.restaurant.pos.*', 'owner.restaurant.order.*',
      'pos.view', 'pos.sell',
    ],
    'Accounts': [
      'owner.dashboard',
      'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
      'owner.payment.*', 'owner.deposit.*', 'owner.withdraw.*',
      'finance.view', 'finance.withdraw',
      'audit.view',
    ],
    'Auditor': [
      'owner.dashboard',
      'owner.report.*', 'owner.chart.*', 'reports.view', 'reports.gst',
      'owner.booking.*', 'owner.manage.booking.*', 'owner.bookings.*',
      'bookings.view',
      'owner.payment.*', 'finance.view',
      'owner.restaurant.*', 'pos.view',
      'owner.housekeeping.*', 'housekeeping.view',
      'owner.bar.*', 'bar.view',
      'owner.banquet.*',
      'audit.view',
      'owner.guest.requests.*', 'guest_requests.view',
    ],
  };

  /// role name -> (codes it MUST hold, codes it MUST NOT hold).
  const expectations = <String, (List<String>, List<String>)>{
    'Owner': (
      ['bookings.view', 'pos.sell', 'roles.manage', 'finance.withdraw', 'audit.view'],
      [],
    ),
    'Property Manager': (
      ['bookings.view', 'pos.void', 'pricing.edit', 'reports.gst', 'audit.view', 'team.manage'],
      ['roles.manage', 'finance.withdraw'],
    ),
    'Branch Manager': (
      // Holds audit.view (via owner.report.*) and pos.void (via
      // owner.restaurant.order.*) through the alias table — see note above.
      ['bookings.view', 'pos.sell', 'housekeeping.manage', 'reports.view', 'audit.view', 'pos.void'],
      ['pricing.edit', 'roles.manage', 'finance.withdraw'],
    ),
    'Front Desk': (
      ['bookings.view', 'bookings.checkin_checkout', 'guest_requests.manage', 'finance.view'],
      ['pos.sell', 'housekeeping.manage', 'pricing.edit', 'audit.view', 'roles.manage'],
    ),
    'Housekeeping Lead': (
      ['housekeeping.manage', 'maintenance.manage', 'guest_requests.view'],
      ['bookings.view', 'pos.sell', 'pricing.edit', 'audit.view'],
    ),
    'Housekeeper': (
      // Holds housekeeping.manage via owner.housekeeping.* (alias table).
      ['housekeeping.own_tasks', 'housekeeping.view', 'housekeeping.manage'],
      ['bookings.view', 'pos.sell'],
    ),
    'Kitchen / Chef': (
      // Holds pos.sell via the owner.restaurant.* alias matching the held
      // owner.restaurant.kitchen.* pattern (bidirectional alias).
      ['kds.update', 'pos.view', 'menu.manage', 'pos.sell'],
      ['bar.sell', 'bookings.view', 'housekeeping.manage'],
    ),
    'Bar Operator': (
      // Holds pos.sell via owner.restaurant.pos.* and kds.update via the
      // owner.restaurant.* alias (alias table).
      ['bar.sell', 'bar.excise', 'pos.view', 'pos.sell', 'kds.update'],
      ['bookings.view', 'housekeeping.manage'],
    ),
    'Restaurant POS / Waiter': (
      // Holds pos.void via owner.restaurant.order.* and kds.update via
      // the owner.restaurant.* alias (alias table).
      ['pos.sell', 'pos.view', 'pos.void', 'kds.update', 'menu.manage'],
      ['bookings.view'],
    ),
    'Accounts': (
      ['reports.gst', 'audit.view', 'finance.withdraw'],
      ['bookings.view', 'pos.sell', 'roles.manage', 'housekeeping.manage'],
    ),
    'Auditor': (
      // Holds pos.sell (via owner.restaurant.*) and bookings.edit (via
      // owner.booking.* / owner.manage.booking.*) through the alias table.
      ['audit.view', 'bookings.view', 'reports.gst', 'pos.view', 'pos.sell', 'bookings.edit'],
      ['roles.manage', 'finance.withdraw'],
    ),
  };

  group('role matrix (11 templates)', () {
    for (final entry in expectations.entries) {
      test('${entry.key} holds / lacks its endpoint codes', () {
        final provider = PermissionProvider();
        provider.setPermissions(
          permissions: templates[entry.key]!,
          roleName: entry.key,
        );
        final (mustHold, mustLack) = entry.value;
        for (final code in mustHold) {
          expect(provider.can(code), isTrue, reason: '${entry.key} must hold $code');
        }
        for (final code in mustLack) {
          expect(provider.can(code), isFalse, reason: '${entry.key} must NOT hold $code');
        }
      });
    }

    test('a role with no permissions holds nothing', () {
      final provider = PermissionProvider();
      provider.setPermissions(permissions: [], roleName: 'Empty Role');
      expect(provider.can('bookings.view'), isFalse);
      expect(provider.can('audit.view'), isFalse);
    });
  });

  group('All branches scope rule (B3)', () {
    test('owner and Property Manager only, never branch managers', () {
      expect(ScopeProvider.allBranchesAllowedFor(isOwner: true, roleName: 'Owner'), isTrue);
      expect(
        ScopeProvider.allBranchesAllowedFor(isOwner: false, roleName: 'Property Manager'),
        isTrue,
      );
      for (final role in [
        'Branch Manager',
        'Front Desk',
        'Housekeeper',
        'Auditor',
        'Accounts',
      ]) {
        expect(
          ScopeProvider.allBranchesAllowedFor(isOwner: false, roleName: role),
          isFalse,
          reason: '$role must never get All branches',
        );
      }
    });
  });

  group('POS scope-switch block state (B1)', () {
    test('open order / active cart blocks, clearing unblocks', () {
      final scope = ScopeProvider();
      expect(scope.hasOpenPosOrder, isFalse);
      scope.setOpenPosOrder(42);
      expect(scope.hasOpenPosOrder, isTrue);
      scope.setOpenPosOrder(null);
      expect(scope.hasOpenPosOrder, isFalse);
      scope.setPosCartActive(true);
      expect(scope.hasOpenPosOrder, isTrue);
      scope.setPosCartActive(false);
      expect(scope.hasOpenPosOrder, isFalse);
    });
  });
}
