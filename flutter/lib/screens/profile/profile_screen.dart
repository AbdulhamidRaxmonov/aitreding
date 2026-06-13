import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../core/theme/app_theme.dart';
import '../../providers/auth_provider.dart';
import '../../widgets/common_widgets.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      appBar: AppBar(title: const Text('Profile')),
      body: Consumer<AuthProvider>(
        builder: (_, auth, __) {
          final user = auth.user;
          if (user == null) return const Center(child: CircularProgressIndicator());

          return SingleChildScrollView(
            padding: const EdgeInsets.all(20),
            child: Column(children: [

              // Avatar & Name
              AppCard(child: Column(children: [
                Stack(alignment: Alignment.bottomRight, children: [
                  CircleAvatar(
                    radius: 44,
                    backgroundColor: AppColors.primary,
                    backgroundImage: user.avatarUrl != null
                        ? CachedNetworkImageProvider(user.avatarUrl!)
                        : null,
                    child: user.avatarUrl == null
                        ? Text(user.name[0].toUpperCase(), style: const TextStyle(
                            fontSize: 32, color: Colors.white, fontWeight: FontWeight.w700,
                          ))
                        : null,
                  ),
                  Container(
                    padding: const EdgeInsets.all(4),
                    decoration: const BoxDecoration(
                      color: AppColors.primary, shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.camera_alt, size: 14, color: Colors.white),
                  ),
                ]),
                const SizedBox(height: 12),
                Text(user.name, style: const TextStyle(
                  color: Colors.white, fontSize: 20, fontWeight: FontWeight.w700,
                )),
                const SizedBox(height: 4),
                Text(user.email, style: const TextStyle(
                  color: AppColors.textSecondary, fontSize: 14,
                )),
                const SizedBox(height: 12),
                if (user.isPremium)
                  const PremiumBadge(label: 'PREMIUM MEMBER')
                else
                  GestureDetector(
                    onTap: () => Navigator.pushNamed(context, '/subscription'),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                      decoration: BoxDecoration(
                        color: AppColors.primary.withOpacity(.1),
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: AppColors.primary.withOpacity(.4)),
                      ),
                      child: const Text('Upgrade to Premium', style: TextStyle(
                        color: AppColors.primary, fontWeight: FontWeight.w600, fontSize: 13,
                      )),
                    ),
                  ),
              ])),
              const SizedBox(height: 16),

              // Stats
              Row(children: [
                Expanded(child: _statCard('Analyses', '12', Icons.bar_chart, AppColors.primary)),
                const SizedBox(width: 10),
                Expanded(child: _statCard('Signals', '8', Icons.trending_up, AppColors.secondary)),
                const SizedBox(width: 10),
                Expanded(child: _statCard('Win Rate', '65%', Icons.emoji_events, AppColors.accent)),
              ]),
              const SizedBox(height: 16),

              // Subscription Info
              if (user.isPremium && user.subscription != null) ...[
                AppCard(child: Row(children: [
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(colors: [Color(0xFFFFD700), Color(0xFFFFA500)]),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(Icons.star, color: Colors.white, size: 20),
                  ),
                  const SizedBox(width: 12),
                  Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                    const Text('Premium Active', style: TextStyle(
                      color: Colors.white, fontWeight: FontWeight.w600,
                    )),
                    const SizedBox(height: 2),
                    Text(
                      'Expires ${user.subscription!.endsAt?.toLocal().toString().split(' ')[0] ?? 'N/A'}',
                      style: const TextStyle(color: AppColors.textSecondary, fontSize: 12),
                    ),
                  ])),
                  TextButton(
                    onPressed: () => Navigator.pushNamed(context, '/subscription'),
                    child: const Text('Manage'),
                  ),
                ])),
                const SizedBox(height: 16),
              ],

              // Menu Items
              AppCard(
                padding: EdgeInsets.zero,
                child: Column(children: [
                  _menuItem(Icons.person_outline,   'Edit Profile',      () => _editProfile(context)),
                  _divider(),
                  _menuItem(Icons.lock_outline,     'Change Password',   () {}),
                  _divider(),
                  _menuItem(Icons.notifications_outlined, 'Notifications', () {}),
                  _divider(),
                  _menuItem(Icons.book_outlined,    'Trading Journal',   () {}),
                  _divider(),
                  _menuItem(Icons.help_outline,     'Help & Support',    () {}),
                  _divider(),
                  _menuItem(Icons.privacy_tip_outlined, 'Privacy Policy', () {}),
                  _divider(),
                  _menuItem(Icons.description_outlined, 'Terms of Service', () {}),
                ]),
              ),
              const SizedBox(height: 16),

              // Logout
              AppCard(
                padding: EdgeInsets.zero,
                child: _menuItem(
                  Icons.logout,
                  'Sign Out',
                  () => _logout(context),
                  color: AppColors.error,
                ),
              ),
              const SizedBox(height: 8),
              const Text('TradeBuddy AI v1.0.0', style: TextStyle(
                color: AppColors.textHint, fontSize: 12,
              )),
              const SizedBox(height: 40),
            ]),
          );
        },
      ),
    );
  }

  Widget _statCard(String label, String value, IconData icon, Color color) {
    return AppCard(
      padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 10),
      child: Column(children: [
        Icon(icon, color: color, size: 22),
        const SizedBox(height: 6),
        Text(value, style: const TextStyle(
          color: Colors.white, fontWeight: FontWeight.w700, fontSize: 18,
        )),
        const SizedBox(height: 2),
        Text(label, style: const TextStyle(color: AppColors.textSecondary, fontSize: 11)),
      ]),
    );
  }

  Widget _menuItem(IconData icon, String label, VoidCallback onTap, {Color? color}) {
    return ListTile(
      onTap: onTap,
      leading: Icon(icon, color: color ?? AppColors.textSecondary, size: 22),
      title: Text(label, style: TextStyle(
        color: color ?? AppColors.textPrimary,
        fontSize: 14,
        fontWeight: FontWeight.w500,
      )),
      trailing: Icon(Icons.chevron_right, color: AppColors.textHint, size: 18),
    );
  }

  Widget _divider() => const Divider(height: 1, indent: 56, endIndent: 0);

  void _editProfile(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: AppColors.cardBg,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (_) => const _EditProfileSheet(),
    );
  }

  Future<void> _logout(BuildContext context) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        backgroundColor: AppColors.cardBg,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Sign Out', style: TextStyle(color: Colors.white)),
        content: const Text('Are you sure you want to sign out?',
          style: TextStyle(color: AppColors.textSecondary)),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false),
            child: const Text('Cancel', style: TextStyle(color: AppColors.textSecondary))),
          TextButton(onPressed: () => Navigator.pop(context, true),
            child: const Text('Sign Out', style: TextStyle(color: AppColors.error))),
        ],
      ),
    );

    if (confirm == true && context.mounted) {
      await context.read<AuthProvider>().logout();
      Navigator.pushReplacementNamed(context, '/login');
    }
  }
}

class _EditProfileSheet extends StatefulWidget {
  const _EditProfileSheet();

  @override
  State<_EditProfileSheet> createState() => _EditProfileSheetState();
}

class _EditProfileSheetState extends State<_EditProfileSheet> {
  late TextEditingController _nameCtrl;
  late TextEditingController _phoneCtrl;

  @override
  void initState() {
    super.initState();
    final user = context.read<AuthProvider>().user;
    _nameCtrl  = TextEditingController(text: user?.name);
    _phoneCtrl = TextEditingController(text: user?.phone);
  }

  @override
  void dispose() {
    _nameCtrl.dispose();
    _phoneCtrl.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    final ok = await context.read<AuthProvider>().updateProfile(
      name: _nameCtrl.text.trim(),
      phone: _phoneCtrl.text.trim().isEmpty ? null : _phoneCtrl.text.trim(),
    );
    if (mounted) {
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text(ok ? 'Profile updated!' : 'Failed to update'),
        backgroundColor: ok ? AppColors.success : AppColors.error,
        behavior: SnackBarBehavior.floating,
      ));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(
        left: 20, right: 20, top: 20,
        bottom: MediaQuery.of(context).viewInsets.bottom + 20,
      ),
      child: Column(mainAxisSize: MainAxisSize.min, children: [
        const Text('Edit Profile', style: TextStyle(
          color: Colors.white, fontSize: 18, fontWeight: FontWeight.w700,
        )),
        const SizedBox(height: 20),
        TextField(
          controller: _nameCtrl,
          style: const TextStyle(color: Colors.white),
          decoration: const InputDecoration(labelText: 'Full Name',
            prefixIcon: Icon(Icons.person_outline, color: AppColors.textHint)),
        ),
        const SizedBox(height: 12),
        TextField(
          controller: _phoneCtrl,
          keyboardType: TextInputType.phone,
          style: const TextStyle(color: Colors.white),
          decoration: const InputDecoration(labelText: 'Phone (optional)',
            prefixIcon: Icon(Icons.phone_outlined, color: AppColors.textHint)),
        ),
        const SizedBox(height: 20),
        Consumer<AuthProvider>(builder: (_, auth, __) => AppButton(
          label: 'Save Changes',
          width: double.infinity,
          loading: auth.loading,
          onPressed: _save,
          icon: Icons.save_outlined,
        )),
      ]),
    );
  }
}
