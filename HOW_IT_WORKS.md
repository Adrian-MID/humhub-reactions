# How the module works

A loose overview of how HumHub Reactions fits into HumHub. This is meant for developers and curious admins - not a step-by-step install guide (see [README.md](README.md) for that).

## The short version

The module adds a **React** button next to posts and comments. Users pick one emoji. Each person gets **one reaction per post or comment** - pick again to change it, or pick the same one to remove it.

Admins choose which emoji are available. Everything else is wired up through HumHub’s normal event system, so the module does not replace core wall or comment templates.

## What happens when someone reacts

1. The user clicks **React** and chooses an emoji from a small picker.
2. JavaScript sends a POST request to the module’s reaction controller.
3. The server checks permissions, validates the emoji key, and saves (or removes) a row in the `reaction` table.
4. The response returns updated counts. The UI updates without reloading the page.

Clicking a count badge opens a modal listing who reacted (optionally filtered to one emoji).

## Where the UI comes from

HumHub already renders action links on wall entries and comments. The module listens for those moments and injects its own widget:

| Hook | What it does |
|------|----------------|
| Wall entry links (init) | Adds the reaction button to posts |
| Comment entry links (init) | Adds the reaction button to comments |
| Wall / comment links (run) | Optionally hides HumHub’s built-in Like button |

All of this lives in `Events.php` and is registered in `config.php`. No core files are modified.

The visible button is the `ReactionButton` widget. It loads current counts from the server when the page is rendered, then hands off clicks to `humhub.reactions.js`.

## Configuration and permissions

**Admin settings** (`ConfigureForm`) store:

- Whether reactions are enabled
- Whether to replace the Like button
- The list of allowed emoji (emoji, label, and a stable key for each)

**Who can react** is controlled by the `CanReact` permission on spaces and profiles. The module also skips archived or unpublished content.

Default emoji (thumbs up, heart, laughing face, and so on) come from `ReactionRegistry`. Their keys match the [unicode-emoji-json](https://github.com/muan/unicode-emoji-json) catalog so admin picks and stored reactions stay consistent.

## Main building blocks

```
Events.php          → hooks into HumHub (menu, wall, comments, cleanup)
ReactionButton      → the React control on each post/comment
ReactionSummary     → stacked emoji + total count (where used)
ReactionController  → react, show counts, user list modal
ReactionService     → load/save reactions, build summaries, cache
ReactionRegistry    → which emoji exist and what they’re called
EmojiCatalog        → full emoji picker data for admin
ConfigureForm       → admin settings load/save
Reaction (model)    → one row per user per content item
```

## Data storage

Each reaction is a row in the `reaction` table:

- **What** was reacted to (`object_model` + `object_id` - a post, comment, etc.)
- **Which** emoji (`emoji_key`, e.g. `thumbs_up`)
- **Who** reacted (`created_by`)

There is a unique index so a user can only have one reaction per item. Changing emoji updates the same row; removing clears it.

Reaction lists for a given post are cached briefly to avoid hammering the database on busy streams. Saving or deleting a reaction clears that cache.

## Cleanup and maintenance

The module tidies up after itself:

- **User deleted** → their reactions are removed
- **Content deleted** → reactions on that content are removed
- **Integrity check** → finds orphaned reactions (missing user or target) and offers to delete them

After a console cache flush, published front-end assets are cleared so CSS/JS updates show up.

## Admin emoji picker

The settings page loads the full emoji catalog (`EmojiCatalog`) grouped by category. Admins search, pick emoji, and reorder the selection. The chosen list is saved as JSON in module settings.

On the front end, only that saved list is offered in the reaction picker.

## Front-end assets

| Asset | Role |
|-------|------|
| `ReactionsAsset` | Wall/comment UI (picker, counts, AJAX) |
| `AdminAsset` | Settings page emoji grid |
| `reactions.css` / `humhub.reactions.js` | Layout and interaction on the stream |
| `reactions.admin.css` / `humhub.reactions.admin.js` | Admin picker behaviour |

Module settings and the enabled reaction list are passed into JavaScript via HumHub’s `registerJsConfig`.

## Typical request flow (diagram)

```
Post/comment rendered
       │
       ▼
Events adds ReactionButton widget
       │
       ▼
ReactionService.buildSummary() ──► reaction table (+ cache)
       │
       ▼
User clicks emoji in picker
       │
       ▼
POST /humhub-reactions/reaction/react
       │
       ▼
ReactionService.toggleReaction()
       │
       ▼
JSON counts back to browser ──► UI updates
```

## What this module deliberately does not do

- It does not add reactions to arbitrary HumHub content types beyond what wall/comment links already cover.
- It does not sync with HumHub’s legacy Like records - it can hide the Like button, but likes and reactions are separate.
- It does not ship custom emoji images; it uses native Unicode emoji everywhere.

## Further reading in the repo

- [README.md](README.md) - install, requirements, configuration
- [CHANGELOG.md](CHANGELOG.md) - version history
- `Events.php` - short comments on each hook
- `tests/unit/` - behaviour covered by automated tests
