# Product Requirements Document (PRD): Wedding Invitation SaaS Platform

## 1. Introduction
This platform is a multi-tenant Software-as-a-Service (SaaS) application designed to allow couples to create, manage, and distribute digital wedding invitations. It provides a highly visual, mobile-first guest experience and comprehensive management tools for couples and platform administrators. 

### 1.1 Objectives
* Provide a seamless, intuitive dashboard for couples to customize their digital invitations.
* Ensure a fast, reliable, and visually appealing experience for guests receiving the invitations.
* Create a robust admin dashboard for platform owners to manage users, templates, and revenue.
* Build a scalable system capable of handling high traffic spikes common with event-based URLs.

### 1.2 Target Audience
* **Couples:** Engaged individuals looking for a modern, digital alternative or supplement to physical invitations.
* **Guests:** Attendees needing event details, location info, and a way to RSVP.
* **Platform Administrators:** Owners managing the SaaS business, templates, and billing.

## 2. Technical Stack
* **Framework:** Laravel (PHP 11+)
* **Frontend UI (Interactive):** Livewire (v3) + Alpine.js
* **Styling:** Tailwind CSS
* **Database:** MySQL
* **Deployment & Hosting:** Docker, aaPanel, Cloudflare Tunnels (for secure local/staging access), Cloudflare CDN (for production).
* **Environment:** Compatible with Arch Linux/CachyOS for development.

## 3. Architecture Overview
The system employs a single-database, multi-tenant architecture. 
* Data isolation is enforced via `tenant_id` (or `couple_id`) foreign keys and Laravel Global Scopes on core models.
* Distinct routing groups separate access:
    * `admin.*` (SuperAdmin access)
    * `app.*` (Couple dashboard)
    * `/*` or `/{couple-slug}` (Public guest frontend)

## 4. Feature Requirements

### 4.1 Guest Frontend (The Digital Invitation)
**Goal:** Deliver a fast, mobile-optimized, beautiful viewing experience.

* **F-G1: Dynamic Greeting:** Parse query parameters (e.g., `?to=Guest+Name`) to display personalized greetings ("Dear Guest Name").
* **F-G2: Interactive RSVP:** A Livewire component allowing guests to confirm attendance, specify party size, and list dietary requirements.
* **F-G3: Event Timeline:** Visual display of schedule (e.g., Ceremony, Reception) with "Add to Calendar" integrations.
* **F-G4: Location Integration:** Embedded maps (Google Maps/OpenStreetMap) with direct routing links.
* **F-G5: Digital Wishing Well:** A real-time guestbook powered by Livewire for guests to leave messages.
* **F-G6: Gift/Angpao Section:** Secure display of bank details or QR codes for digital wallets.
* **F-G7: Background Audio:** Optional background music player utilizing Alpine.js to ensure continuous playback independent of Livewire DOM updates.

### 4.2 Couple Dashboard (Tenant Area)
**Goal:** Provide an intuitive interface for event management and invitation customization.

* **F-C1: Live Preview Editor:** Split-screen interface for real-time visualization of changes made to the invitation details or theme.
* **F-C2: Guest Management (CRM):** Table interface to add guests, generate unique sharing links (WhatsApp ready), and track RSVP status.
* **F-C3: Theme Selection:** Browse and apply pre-built UI templates and color schemes.
* **F-C4: Media Management:** Upload interface for pre-wedding photos with automatic background optimization (compression via Laravel Image Intervention).
* **F-C5: Event Detail Configuration:** Forms to update venue, dates, story, and gift preferences.
* **F-C6: RSVP Analytics:** Basic dashboard displaying attendance statistics (e.g., headcount, pending RSVPs).

### 4.3 Admin Dashboard (Platform Management)
**Goal:** Oversee the SaaS operations, users, and content.

* **F-A1: Tenant Management:** View, suspend, or activate couple accounts.
* **F-A2: Template Builder/Manager:** Interface to add new themes, configure CSS variables, or manage existing templates available to couples.
* **F-A3: Subscription/Billing Management:** Track active subscriptions, payment history, and manage pricing tiers.
* **F-A4: System Analytics:** View platform-wide metrics (active invitations, storage utilization, traffic overview).

## 5. Non-Functional Requirements
* **Performance:** Guest frontends must be highly cacheable (via CDN) to withstand sudden traffic surges when invitations are sent en masse.
* **Security:** Strict tenant scoping must be enforced to prevent data leakage between couples. Rate limiting on RSVP submissions to prevent spam.
* **Responsiveness:** All interfaces (Guest, Couple, Admin) must be fully responsive, with the Guest frontend prioritizing a "mobile-first" design.

## 6. Future Considerations
* Custom domain mapping for premium couples (e.g., `johnandjane.com`).
* Multi-language support for invitations.
* Integration with WhatsApp API for automated RSVP reminders.
