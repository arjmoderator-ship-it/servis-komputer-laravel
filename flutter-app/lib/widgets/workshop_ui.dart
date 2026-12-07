import 'dart:ui';
import 'package:flutter/material.dart';
import '../utils/app_theme.dart';

class WorkshopStatusBadge extends StatelessWidget {
  final String status;

  const WorkshopStatusBadge({super.key, required this.status});

  Color _resolveColor(BuildContext context) {
    final palette = Theme.of(context).extension<WorkshopPalette>();
    final s = status.toLowerCase();
    if (s.contains('selesai') || s.contains('ambil')) {
      return palette?.statusDone ?? const Color(0xFF10B981);
    }
    if (s.contains('proses') || s.contains('kerjakan')) {
      return palette?.statusProcess ?? const Color(0xFFF59E0B);
    }
    if (s.contains('batal')) {
      return palette?.statusCancel ?? const Color(0xFFF43F5E);
    }
    return palette?.statusWaiting ?? const Color(0xFF38BDF8);
  }

  @override
  Widget build(BuildContext context) {
    final color = _resolveColor(context);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.13),
        borderRadius: BorderRadius.circular(6),
        border: Border.all(color: color.withValues(alpha: 0.35), width: 1),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 6,
            height: 6,
            decoration: BoxDecoration(color: color, shape: BoxShape.circle),
          ),
          const SizedBox(width: 6),
          Text(
            status.toUpperCase(),
            style: TextStyle(
              color: color,
              fontSize: 11,
              fontWeight: FontWeight.w700,
              letterSpacing: 0.4,
              fontFeatures: const [FontFeature.tabularFigures()],
            ),
          ),
        ],
      ),
    );
  }
}

class ServiceTicketCard extends StatelessWidget {
  final String kodeServis;
  final String namaPelanggan;
  final String perangkat;
  final String keluhan;
  final String status;
  final String biayaText;
  final String tanggalText;
  final VoidCallback? onTap;

  const ServiceTicketCard({
    super.key,
    required this.kodeServis,
    required this.namaPelanggan,
    required this.perangkat,
    required this.keluhan,
    required this.status,
    required this.biayaText,
    required this.tanggalText,
    this.onTap,
  });

  Color _accentBarColor(BuildContext context) {
    final palette = Theme.of(context).extension<WorkshopPalette>();
    final s = status.toLowerCase();
    if (s.contains('selesai') || s.contains('ambil')) {
      return palette?.statusDone ?? const Color(0xFF10B981);
    }
    if (s.contains('proses')) {
      return palette?.statusProcess ?? const Color(0xFFF59E0B);
    }
    if (s.contains('batal')) {
      return palette?.statusCancel ?? const Color(0xFFF43F5E);
    }
    return palette?.statusWaiting ?? const Color(0xFF38BDF8);
  }

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final barColor = _accentBarColor(context);

    return Material(
      color: theme.colorScheme.surface,
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: theme.colorScheme.outline),
          ),
          child: IntrinsicHeight(
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Container(
                  width: 4,
                  decoration: BoxDecoration(
                    color: barColor,
                    borderRadius: const BorderRadius.only(
                      topLeft: Radius.circular(11),
                      bottomLeft: Radius.circular(11),
                    ),
                  ),
                ),
                Expanded(
                  child: Padding(
                    padding: const EdgeInsets.all(14),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              kodeServis,
                              style: TextStyle(
                                fontSize: 12.5,
                                fontWeight: FontWeight.w700,
                                color: theme.colorScheme.primary,
                                letterSpacing: 0.3,
                                fontFeatures: const [FontFeature.tabularFigures()],
                              ),
                            ),
                            WorkshopStatusBadge(status: status),
                          ],
                        ),
                        const SizedBox(height: 8),
                        Text(
                          perangkat,
                          style: const TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.w700,
                            letterSpacing: -0.2,
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          '$namaPelanggan • $keluhan',
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                          style: TextStyle(
                            fontSize: 13,
                            color: theme.colorScheme.onSurface.withValues(alpha: 0.68),
                          ),
                        ),
                        const SizedBox(height: 12),
                        Divider(height: 1, color: theme.colorScheme.outline),
                        const SizedBox(height: 10),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              tanggalText,
                              style: TextStyle(
                                fontSize: 11.5,
                                color: theme.colorScheme.onSurface.withValues(alpha: 0.55),
                                fontFeatures: const [FontFeature.tabularFigures()],
                              ),
                            ),
                            Text(
                              biayaText,
                              style: const TextStyle(
                                fontSize: 13.5,
                                fontWeight: FontWeight.w700,
                                fontFeatures: [FontFeature.tabularFigures()],
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class WorkshopMetricTile extends StatelessWidget {
  final String label;
  final String value;
  final IconData icon;
  final Color? accentColor;

  const WorkshopMetricTile({
    super.key,
    required this.label,
    required this.value,
    required this.icon,
    this.accentColor,
  });

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final accent = accentColor ?? theme.colorScheme.primary;

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: theme.colorScheme.outline),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Flexible(
                child: Text(
                  label.toUpperCase(),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    fontSize: 11,
                    fontWeight: FontWeight.w700,
                    letterSpacing: 0.5,
                    color: theme.colorScheme.onSurface.withValues(alpha: 0.6),
                  ),
                ),
              ),
              Container(
                padding: const EdgeInsets.all(6),
                decoration: BoxDecoration(
                  color: accent.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(7),
                ),
                child: Icon(icon, size: 16, color: accent),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Text(
            value,
            style: const TextStyle(
              fontSize: 21,
              fontWeight: FontWeight.w800,
              letterSpacing: -0.5,
              fontFeatures: [FontFeature.tabularFigures()],
            ),
          ),
        ],
      ),
    );
  }
}

class WorkshopSkeletonBox extends StatefulWidget {
  final double height;
  final double width;
  final double radius;

  const WorkshopSkeletonBox({
    super.key,
    this.height = 84,
    this.width = double.infinity,
    this.radius = 12,
  });

  @override
  State<WorkshopSkeletonBox> createState() => _WorkshopSkeletonBoxState();
}

class _WorkshopSkeletonBoxState extends State<WorkshopSkeletonBox>
    with SingleTickerProviderStateMixin {
  late final AnimationController _controller;

  @override
  void initState() {
    super.initState();
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 1100),
    )..repeat(reverse: true);
  }

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final base = Theme.of(context).colorScheme.outline;
    return FadeTransition(
      opacity: Tween<double>(begin: 0.35, end: 0.75).animate(_controller),
      child: Container(
        height: widget.height,
        width: widget.width,
        decoration: BoxDecoration(
          color: base,
          borderRadius: BorderRadius.circular(widget.radius),
        ),
      ),
    );
  }
}
