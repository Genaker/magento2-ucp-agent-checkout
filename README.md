# Universal Commerce Protocol (UCP) for Magento 2

**Transform your Magento store into an AI-powered commerce destination with seamless agentic shopping experiences.**

## Overview

The Universal Commerce Protocol (UCP) is the industry standard for enabling AI agents, chatbots, and intelligent platforms to discover, browse, and purchase products directly from your store. This Magento 2 extension implements the complete UCP specification, making your store compatible with the next generation of agentic commerce.

Built by Google in collaboration with industry leaders including Shopify, Etsy, Wayfair, Target, and Walmart, UCP is endorsed by over 20 global partners across the ecosystem including Adyen, American Express, Best Buy, Flipkart, Macy's, Mastercard, Stripe, The Home Depot, Visa, and Zalando.

## Why UCP Matters

As commerce becomes increasingly agentic and distributed, the ability for AI assistants to seamlessly interact with your store is no longer optional—it's essential. UCP provides a standardized language that allows AI agents to understand your product catalog, facilitate purchases, and manage orders without requiring custom integrations for every platform.

**The Problem:** Without UCP, AI agents can see your products but cannot execute purchases, leading to abandoned shopping journeys and lost revenue opportunities.

**The Solution:** This extension implements UCP capabilities that enable AI agents to discover your store, verify checkout support, and complete purchases through standardized APIs.

## Key Features

### 🛒 Complete UCP Checkout Capability

Enable AI agents to facilitate checkout sessions directly from your store. The checkout capability supports quote creation, updates, cancellation, and completion—all through standardized UCP endpoints. Agents can create checkout sessions, modify line items, update buyer information, and complete purchases programmatically.

**What it enables:**
- AI agents can add products to cart and initiate checkout
- Real-time price and tax calculations
- Secure checkout session management
- Order completion with automatic order confirmation

### 📦 UCP Order Capability

Provide real-time order lifecycle updates to AI agents through webhook-based notifications. Agents can track order status, receive shipment updates, and handle returns through standardized order events.

**What it enables:**
- Webhook registration for order events
- Real-time status updates (shipped, delivered, returned, canceled)
- Seamless order tracking integration
- Post-purchase experience management

### 🔐 UCP Identity Linking Capability

Enable secure authorization for AI agents to act on behalf of users through OAuth 2.0 standard authentication. This ensures agents can maintain authorized relationships without sharing user credentials.

**What it enables:**
- OAuth 2.0 authorization flow
- Secure token exchange
- User consent management
- Agent authorization tracking

### 🎯 Native Commerce Attribute - Master Switch

The `native_commerce` attribute is automatically added to all products and enabled by default. This is the "Master Switch" that tells AI agents your store supports UCP. Without it, agents will see your products but won't show "Buy" buttons.

**What it enables:**
- Automatic attribute creation on installation
- Enabled by default for all products
- Per-product control (disable for specific products if needed)
- Available in product feeds for AI agent discovery

### 🌐 HTML JSON-LD Structured Data

Automatically injects semantic microdata into product pages that AI agents can scrape in real-time. This provides instant verification of UCP support directly from your HTML, ensuring agents can verify checkout capability before attempting purchases.

**What it enables:**
- Real-time UCP capability verification (vs. 24-hour-old feed data)
- Trust signal for AI agents (treats as "executable" vs. "potential")
- Price and availability accuracy verification
- Discovery during live search and browse sessions

**Why it matters:**
- Prevents "Price/Availability Mismatch" errors that can get stores flagged
- Provides instant verification vs. waiting for feed crawls
- Ensures agents see accurate, real-time product information
- Privacy-safe (no user-specific data in public HTML)

### 🚀 Simplest Redirect Flow - Lite Integration

For stores that want UCP compatibility without building custom checkout UIs, the extension provides a "Lite" integration that redirects AI agents to your native Magento checkout. This is perfect for stores that want to enable AI commerce quickly.

**What it enables:**
- UCP handshake with `continue_url` pointing to Magento cart
- AI agents show "Complete Purchase on Store" button
- Users complete purchase on your existing Magento checkout
- Zero custom UI development required

**How it works:**
- AI agent creates checkout session via UCP
- Server responds with `continue_url` to your cart page
- Agent redirects user to complete purchase natively
- Seamless handoff to your existing checkout flow

### 🔍 Capability Discovery

AI agents can discover your store's UCP capabilities through standardized discovery endpoints. This allows agents to automatically configure themselves based on what your store supports.

**What it enables:**
- Automatic capability detection
- Payment handler discovery (Stripe, Google Pay, etc.)
- Endpoint auto-configuration
- Version compatibility checking

## Benefits for Your Business

### Increased Revenue Opportunities

Enable AI-powered shopping experiences that reach customers wherever they are—chatbots, voice assistants, visual commerce platforms, and more. Every AI interaction becomes a potential sales opportunity.

### Reduced Abandonment

Standardized checkout flows reduce friction and prevent abandoned carts. AI agents can complete purchases programmatically without requiring users to navigate multiple pages.

### Future-Proof Your Store

UCP is the emerging standard for agentic commerce. By implementing it now, you're positioning your store for the future of digital commerce where AI agents play a central role in shopping experiences.

### No Custom Integrations Needed

Instead of building custom integrations for every AI platform, UCP provides one standard that works across all agents. One implementation, infinite possibilities.

### Maintain Control

You remain the Merchant of Record with full control over business rules, pricing, and customer relationships. UCP facilitates commerce but doesn't replace your existing infrastructure.

## How It Works

### For AI Agents

1. **Discovery:** Agent discovers your store supports UCP through product feeds or HTML JSON-LD
2. **Capability Check:** Agent verifies checkout capability via discovery endpoint
3. **Checkout Initiation:** Agent creates checkout session with product and buyer information
4. **Purchase Completion:** Agent completes purchase and receives order confirmation
5. **Order Tracking:** Agent tracks order status through webhook notifications

### For Your Store

1. **Installation:** Install the extension and run setup
2. **Automatic Configuration:** Native commerce attribute is enabled for all products
3. **JSON-LD Injection:** Structured data automatically added to product pages
4. **API Endpoints:** UCP endpoints become available for agent interactions
5. **Order Processing:** Orders flow through your existing Magento order management

## Installation

The extension integrates seamlessly with your existing Magento 2 installation. After installation, all products automatically have UCP support enabled, and AI agents can immediately discover and interact with your store.

## Technical Specifications

- **UCP Version:** 2026-01-11
- **Magento Compatibility:** Magento 2.x / Adobe Commerce
- **PHP Requirements:** PHP 8.1+
- **Transport Protocols:** REST API, JSON-RPC
- **Authentication:** OAuth 2.0
- **Data Format:** JSON-LD, Schema.org

## Industry Recognition

UCP is developed by Google in collaboration with industry leaders and endorsed by major payment providers, retailers, and technology platforms. By implementing UCP, you're aligning your store with the future direction of digital commerce.

## Support and Documentation

This extension implements the complete UCP specification as defined by the Universal Commerce Protocol working group. For detailed technical documentation, visit the official UCP specification at ucp.dev.

## License

MIT License - Open source and free to use.

---

**Ready to enable AI-powered commerce? Install this extension and make your Magento store discoverable by AI agents worldwide.**
