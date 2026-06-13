import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../core/theme/app_theme.dart';
import '../../providers/auth_provider.dart';
import '../../widgets/common_widgets.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _formKey    = GlobalKey<FormState>();
  final _emailCtrl  = TextEditingController();
  final _passCtrl   = TextEditingController();
  bool  _obscure    = true;

  @override
  void dispose() {
    _emailCtrl.dispose();
    _passCtrl.dispose();
    super.dispose();
  }

  Future<void> _login() async {
    if (!_formKey.currentState!.validate()) return;
    final auth = context.read<AuthProvider>();
    final ok   = await auth.login(
      email: _emailCtrl.text.trim(),
      password: _passCtrl.text,
    );
    if (ok && mounted) Navigator.pushReplacementNamed(context, '/home');
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.darkBg,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 32),
          child: Consumer<AuthProvider>(
            builder: (_, auth, __) => Form(
              key: _formKey,
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                // Logo
                Center(
                  child: Column(children: [
                    Container(
                      width: 70, height: 70,
                      decoration: BoxDecoration(
                        gradient: const LinearGradient(
                          colors: [AppColors.primary, Color(0xFF9C8FFF)],
                        ),
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: const Icon(Icons.candlestick_chart, size: 38, color: Colors.white),
                    ),
                    const SizedBox(height: 16),
                    const Text('Welcome Back', style: TextStyle(
                      fontSize: 26, fontWeight: FontWeight.w700, color: Colors.white,
                    )),
                    const SizedBox(height: 6),
                    const Text('Sign in to your account', style: TextStyle(
                      color: AppColors.textSecondary, fontSize: 14,
                    )),
                  ]),
                ),
                const SizedBox(height: 40),

                // Error
                if (auth.error != null) ...[
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: AppColors.error.withOpacity(.1),
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(color: AppColors.error.withOpacity(.3)),
                    ),
                    child: Row(children: [
                      const Icon(Icons.error_outline, color: AppColors.error, size: 16),
                      const SizedBox(width: 8),
                      Expanded(child: Text(auth.error!, style: const TextStyle(
                        color: AppColors.error, fontSize: 13,
                      ))),
                    ]),
                  ),
                  const SizedBox(height: 16),
                ],

                // Email
                const Text('Email', style: TextStyle(
                  color: AppColors.textSecondary, fontSize: 13, fontWeight: FontWeight.w500,
                )),
                const SizedBox(height: 8),
                TextFormField(
                  controller: _emailCtrl,
                  keyboardType: TextInputType.emailAddress,
                  textInputAction: TextInputAction.next,
                  style: const TextStyle(color: Colors.white),
                  decoration: const InputDecoration(
                    hintText: 'your@email.com',
                    prefixIcon: Icon(Icons.email_outlined, color: AppColors.textHint),
                  ),
                  validator: (v) => (v?.isEmpty ?? true) ? 'Email required' : null,
                ),
                const SizedBox(height: 20),

                // Password
                const Text('Password', style: TextStyle(
                  color: AppColors.textSecondary, fontSize: 13, fontWeight: FontWeight.w500,
                )),
                const SizedBox(height: 8),
                TextFormField(
                  controller: _passCtrl,
                  obscureText: _obscure,
                  textInputAction: TextInputAction.done,
                  onFieldSubmitted: (_) => _login(),
                  style: const TextStyle(color: Colors.white),
                  decoration: InputDecoration(
                    hintText: '••••••••',
                    prefixIcon: const Icon(Icons.lock_outline, color: AppColors.textHint),
                    suffixIcon: IconButton(
                      icon: Icon(
                        _obscure ? Icons.visibility_off_outlined : Icons.visibility_outlined,
                        color: AppColors.textHint,
                      ),
                      onPressed: () => setState(() => _obscure = !_obscure),
                    ),
                  ),
                  validator: (v) => (v?.length ?? 0) < 6 ? 'Min 6 characters' : null,
                ),
                const SizedBox(height: 12),

                // Forgot
                Align(
                  alignment: Alignment.centerRight,
                  child: TextButton(
                    onPressed: () {},
                    child: const Text('Forgot password?', style: TextStyle(
                      color: AppColors.primary, fontSize: 13,
                    )),
                  ),
                ),
                const SizedBox(height: 24),

                // Login Button
                AppButton(
                  label: 'Sign In',
                  width: double.infinity,
                  loading: auth.loading,
                  onPressed: _login,
                  icon: Icons.login,
                ),
                const SizedBox(height: 32),

                // Register Link
                Center(child: Row(mainAxisAlignment: MainAxisAlignment.center, children: [
                  const Text("Don't have an account? ", style: TextStyle(
                    color: AppColors.textSecondary, fontSize: 14,
                  )),
                  GestureDetector(
                    onTap: () => Navigator.pushNamed(context, '/register'),
                    child: const Text('Sign Up', style: TextStyle(
                      color: AppColors.primary, fontSize: 14, fontWeight: FontWeight.w600,
                    )),
                  ),
                ])),
              ]),
            ),
          ),
        ),
      ),
    );
  }
}
