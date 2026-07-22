# ArtArc — Demo Accounts & Roles Reference

This file lists every demo account seeded by `db/demo_seed.sql` and `db/demo_seed_v2.sql`,
plus the full capability list for each user role.

> **Login URL:** http://localhost/ArtArc/pages/login.php
> **Universal demo password:** `demo123` *(applies to every account in the tables below)*

---

## 1. Demo Accounts

### Administrator (1 account)

| Email                | Password   | Role  | Notes                                |
| -------------------- | ---------- | ----- | ------------------------------------ |
| `admin@gmail.com`    | *(custom)* | admin | Production-grade admin (real password held by site owner) |

> A demo `admin` is **not** seeded automatically. Create one in phpMyAdmin
> by running an `INSERT` against `users` with `role='admin'` and
> `password = '$2y$10$0G8j6BbedHCWV/KL3Gf2AufiDb641D.8.kG20YZXnt0rAnOHS7yge'`
> (which corresponds to the password used during local development).

### Creators

| Email                          | Full Name           | Source        |
| ------------------------------ | ------------------- | ------------- |
| `fatima.creator@demo.com`      | Fatima Al-Rashid    | demo_seed     |
| `mohammed.creator@demo.com`    | Mohammed Tariq      | demo_seed     |
| `noura.creator@demo.com`       | Noura Al-Saud       | demo_seed_v2  |
| `ali.creator@demo.com`         | Ali Hassan          | demo_seed_v2  |
| `sara.creator@demo.com`        | Sara Al-Fayed       | demo_seed_v2  |
| `aisha.creator@demo.com`       | Aisha Al-Harbi      | demo_seed_v2  |

### Organizations (Production Companies)

| Email             | Full Name      | Source        |
| ----------------- | -------------- | ------------- |
| `alnour@demo.com` | Al-Nour Films  | demo_seed     |
| `neom@demo.com`   | Neom Pictures  | demo_seed_v2  |
| `fikra@demo.com`  | Fikra Studios  | demo_seed_v2  |
| `sahara@demo.com` | Sahara Films   | demo_seed_v2  |

### Audience Members

| Email                       | Full Name        | Source        |
| --------------------------- | ---------------- | ------------- |
| `reem.viewer@demo.com`      | Reem Al-Mansoori | demo_seed     |
| `omar.viewer@demo.com`      | Omar Abdullah    | demo_seed     |
| `hind.viewer@demo.com`      | Hind Al-Otaibi   | demo_seed_v2  |
| `faisal.viewer@demo.com`    | Faisal Al-Dosari | demo_seed_v2  |
| `laila.viewer@demo.com`     | Laila Al-Qahtani | demo_seed_v2  |

> All seeded accounts share the password **`demo123`** (bcrypt hash already in the seed files).

---

## 2. Role Capabilities

ArtArc maps four roles onto a four-tier permission ladder defined in
`includes/permissions.php`:

| Role           | Tier        |
| -------------- | ----------- |
| `admin`        | Moderator   |
| `creator`      | Uploader    |
| `organization` | Uploader    |
| `audience`     | Commenter   |
| *(guest)*      | Viewer      |

---

### 🎬 Creator — *Film Creator*

A creator submits original film concepts and tracks them through review.

**Can do:**
- Browse all public content (showcase, movies, forum, trending, vault).
- View full idea details (his/her own and other approved ideas).
- **Submit a film idea** with title, logline, synopsis, pitch, treatment, genre, and an optional video upload (MP4/WebM/MOV up to 500 MB).
- **Apply to opportunities** posted by organizations.
- **Boost** approved ideas to the Trending list (Premium subscription required).
- **Contribute prompts** to the Vault (brainstorm bank).
- **Comment, like and post** in the Forum.
- **Chat** with organizations and other creators about specific ideas.
- **Watch full movies** when subscribed to Premium.
- View detailed status history and any moderator comments on his/her submissions.

**Cannot do:**
- Approve or reject other users' content.
- Post opportunities (only organizations can).
- Manage other users' accounts.

**Key pages:**
`pages/dashboard.php` · `pages/creator/submit-idea.php` · `pages/creator/my-submissions.php` · `pages/creator/boost-idea.php`

---

### 🏢 Organization — *Production Company*

An organization scouts ideas and posts opportunities for creators.

**Can do:**
- Browse all public content.
- **Browse approved ideas** filtered by genre (`pages/organization/browse-ideas.php`).
- **Send collaboration or purchase requests** (`agreement_records`) to creators, with NDA acknowledgement.
- **Post opportunities** of type funding / collaboration / mentorship / competition / residency / other.
- Track every opportunity, agreement, and creator response from the dashboard.
- **Chat** with creators about specific ideas.
- Comment, like and post in the Forum.
- Watch full movies when subscribed to Premium.

**Cannot do:**
- Submit film ideas (creator role only).
- Approve/reject content site-wide.
- Manage user accounts.

**Key pages:**
`pages/dashboard.php` · `pages/organization/browse-ideas.php` · `pages/organization/post-opportunity.php`

---

### 🎟️ Audience — *Audience Member*

A regular fan or community member.

**Can do:**
- Browse all public content.
- View full idea details.
- **Like, comment and create posts** in the Forum.
- **Contribute prompts** to the Vault.
- Watch full movies when subscribed to Premium.

**Cannot do:**
- Submit film ideas or post opportunities.
- Boost ideas.
- Moderate content or manage users.

**Key pages:**
`pages/contribute.php` · `pages/forum.php` · `pages/movies.php` · `pages/vault.php`

---

### 🛡️ Admin — *Administrator*

Full control over the platform — has every Moderator capability.

**Can do (in addition to all read-only browsing):**
- **Moderate film ideas** — approve / reject / mark as under review.
- **Moderate Vault prompts** — approve / reject submissions.
- **Open or close opportunities** posted by organizations.
- **Manage users** (`pages/admin/manage-users.php`):
  - Change a user's role.
  - Activate / deactivate accounts.
  - Delete accounts (cannot delete own account from this panel).
- View global stats: total users, pending ideas, pending vault items, open opportunities, all agreements.
- Review the **submission status history** (audit trail of every status change with admin comments).

**Cannot do:**
- Submit ideas, post opportunities, or boost content (admins manage, they don't author).

**Key pages:**
`pages/admin/moderate-content.php` · `pages/admin/manage-users.php` · `pages/dashboard.php`

---

### 👁️ Guest *(not logged-in)*

A visitor without an account.

**Can do:**
- View public sections: home, showcase, movies (preview only), forum (read), trending.
- Read the legal pages (NDA, Platform Terms, Copyright Policy).

**Cannot do:**
- View an idea's full detail page (NDA gate).
- Like, comment, post, submit, or chat.
- Watch full movies (preview only — must subscribe).

---

## 3. Capability Matrix Reference

The authoritative capability map lives in `includes/permissions.php`
under `_permission_matrix()`. To check a capability in code:

```php
require_once 'includes/permissions.php';
if (can('upload_idea')) { /* show submit form */ }
```

| Capability             | Viewer | Commenter | Uploader | Moderator |
| ---------------------- |:------:|:---------:|:--------:|:---------:|
| view_public_content    | ✅     | ✅        | ✅       | ✅        |
| view_idea_detail       |        | ✅        | ✅       | ✅        |
| comment                |        | ✅        | ✅       | ✅        |
| create_forum_post      |        | ✅        | ✅       | ✅        |
| like                   |        | ✅        | ✅       | ✅        |
| upload_vault_prompt    |        | ✅        | ✅       | ✅        |
| watch_movies           |        | ✅        | ✅       | ✅        |
| upload_idea            |        |           | ✅       | ✅        |
| post_opportunity       |        |           | ✅       | ✅        |
| boost_idea             |        |           | ✅       | ✅        |
| moderate_content       |        |           |          | ✅        |
| manage_users           |        |           |          | ✅        |
| delete_any_post        |        |           |          | ✅        |

---

## 4. How to Reset / Re-seed the Database

1. Open phpMyAdmin → `artarc_db`.
2. Drop and re-import `db/artarc_db.sql` for a fresh schema.
3. Run `db/demo_seed.sql` (base demo data — 5 users, 4 ideas, 3 forum posts).
4. Run `db/demo_seed_v2.sql` (expands to 15 users plus 12 extra ideas and richer activity).
5. Apply `db/migrations/2026-05-01_chat_messages.sql` to enable the chat feature.

After this, every account in the tables above can sign in with **`demo123`**.
