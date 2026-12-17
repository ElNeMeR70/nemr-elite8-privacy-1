<?php
header('Content-Type: text/html; charset=UTF-8');
$appParam = htmlspecialchars(preg_replace('/[^A-Za-z0-9._-]/', '', $_GET['app'] ?? 'Velvet &amp; Wine: Couples Game (com.elnemer.velvetCouplesGame)'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy &amp; Official Support | <?php echo $appParam; ?> — ElNeMeR AI Studio</title>
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0B111E; color: #F1F5F9; margin: 0; padding: 32px 16px; line-height: 1.7; }
    .box { max-width: 820px; margin: 0 auto; background: #131C2E; border: 1px solid #23324D; border-radius: 22px; padding: 34px 28px; }
    h1 { font-size: 26px; margin-top: 0; color: #38BDF8; }
    h2 { font-size: 18px; margin-top: 26px; color: #10B981; }
    .badge { display: inline-block; background: rgba(16,185,129,0.15); color: #34D399; border: 1px solid rgba(16,185,129,0.35); padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; margin-bottom: 14px; }
    a { color: #38BDF8; }
    footer { margin-top: 32px; padding-top: 18px; border-top: 1px solid #23324D; font-size: 13px; color: #94A3B8; }
  </style>
</head>
<body>
  <div class="box">
    <span class="badge">Zero Ad Tracking • On-Device Privacy • Apple StoreKit 2</span>
    <h1>Privacy Policy &amp; Player Support</h1>
    <p><strong>Application / Bundle Identifier:</strong> <code><?php echo $appParam; ?></code><br>
    <strong>Developer &amp; Publisher:</strong> Eng. Mahmoud ElNeMeR — ElNeMeR AI Studio (<a href="https://elnemer-ai.com">elnemer-ai.com</a>)</p>

    <h2>1. Zero Data Collection &amp; Zero Cross-App Tracking</h2>
    <p>We do not require user accounts, email sign-up, or personal identity registration. All local scores, game progress, calculators, checklists, and preferences are stored directly on your iOS device. We embed <strong>zero third-party advertising SDKs</strong>, never collect IDFA, and never sell or share user data with data brokers.</p>

    <h2>2. Optional Ephemeral AI / Cloud Features</h2>
    <p>Where an application offers optional online tips or cross-promo catalog lookups, requests are transmitted securely over HTTPS without personal identifiers and are processed ephemerally in memory without retention.</p>

    <h2>3. Auto-Renewable Subscriptions (Apple StoreKit 2)</h2>
    <p>Optional VIP Pass subscriptions are billed and managed directly by Apple through your Apple ID account. You may manage or cancel subscriptions anytime in <em>iOS Settings &gt; Apple ID &gt; Subscriptions</em>. Standard Apple Terms of Use apply: <a href="https://www.apple.com/legal/internet-services/itunes/dev/stdeula/">Apple Standard EULA</a>.</p>

    <h2>4. Official Customer Support</h2>
    <p>For questions, support, or feedback, contact our team directly at <a href="mailto:info@elnemer-ai.com">info@elnemer-ai.com</a> (Response SLA: within 24 hours).</p>

    <footer>© <?php echo date('Y'); ?> Mahmoud ElNeMeR — ElNeMeR AI Studio. All rights reserved.</footer>
  </div>
</body>
</html>
