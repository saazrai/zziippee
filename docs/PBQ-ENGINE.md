# PBQ (Performance-Based Question) Engine

## Overview

A CompTIA-style diagram-based assessment engine that allows users to interact with architectural diagrams by assigning options to positioned components. This system supports:

- **JSON-driven configuration** - All PBQs are defined in JSON files
- **Diagram background** - Background images with positioned interactive components
- **Dropdown-based interaction** - Each component has 1-2 dropdown slots
- **Unique option constraint** - Each option can only be used once globally
- **Partial scoring** - Supports partial credit for partially correct answers
- **Drag-and-drop builder** - Admin interface for creating PBQs

## Architecture

### Components

```
resources/js/components/pbq/
├── PBQRenderer.vue        # Main engine component
├── PBQComponentBox.vue    # Individual component box
└── PBQTerminalModal.vue   # Simulated terminal UI
```

```
resources/js/pages/pbq/
├── Demo.vue                # Demo PBQ page
└── Index.vue               # Public PBQ listing (API-driven)
```

```
resources/js/pages/Admin/
└── PBQBuilder.vue          # Admin builder interface
```

### Database Schema

```
pbqs
----
id                  - Primary key
pbq_id              - UUID for the PBQ
type                - Enum: diagram_control_mapping, network_configuration, etc.
title               - PBQ title
description         - Short description
instructions        - User instructions
background_image    - Path to background diagram
background_containers - JSON: dimensions and positioning settings
options             - JSON: available options for selection
constraints         - JSON: scoring and interaction constraints
components          - JSON: component definitions
scoring             - JSON: scoring configuration
metadata            - JSON: additional metadata
status              - draft, active, archived
is_published        - Boolean publication status

pbq_attempts
------------
id                  - Primary key
user_id             - Foreign key (nullable for guests)
pbq_id              - Foreign key to pbqs
status              - in_progress, submitted, graded, reviewed
answers             - JSON: user answers by component
result              - JSON: scoring result
score               - Final score percentage
total               - Total possible points
correct             - Number correct
incorrect           - Number incorrect
component_details   - JSON: per-component scoring
started_at          - Attempt start time
submitted_at        - Submission time
graded_at           - Grading time
```

## JSON Schema

### PBQ Configuration

```json
{
  "id": "pbq_ai_controls_01",
  "type": "diagram_control_mapping",
  "title": "AI Infrastructure Security Controls",
  "description": "Configure security controls for AI infrastructure",
  "instructions": "Assign the appropriate security control to each component. Each control can only be used once.",
  "background_image": "/images/pbq/ai-architecture.svg",
  "background_containers": {
    "use_percentage": true,
    "width": 1200,
    "height": 900
  },
  "options": [
    {
      "value": "connection_rate_limits",
      "label": "Connection rate limits",
      "hint": "Limits connections per time period"
    }
  ],
  "constraints": {
    "unique_options": true,
    "options_per_component": 2,
    "allow_partial_submission": true
  },
  "components": [
    {
      "id": "cloud_control_plane",
      "label": "Cloud control plane",
      "description": "Central orchestration layer",
      "position": { "x": 40, "y": 8 },
      "size": { "width": 20, "height": 15 },
      "slots": 2,
      "correct_answers": ["iam_policies", "resource_policies"],
      "category": "governance"
    }
  ],
  "scoring": {
    "method": "component_based",
    "per_component_correct": 1,
    "per_component_partial": 0.5,
    "negative_marking": false
  },
  "metadata": {
    "version": "1.0",
    "tags": ["ai", "security", "infrastructure"],
    "difficulty": "intermediate",
    "estimated_time_minutes": 15
  }
}
```

## API Endpoints

### Public Endpoints

```
GET  /api/pbqs                    - List all PBQs
GET  /api/pbqs/{id}               - Get PBQ details
POST /api/pbqs/{id}/submit        - Submit answers (no auth required)
GET  /api/pbqs/{id}/attempts       - Get attempts (admin only)
```

### Protected Endpoints

```
GET  /api/pbqs/attempts           - Get user's attempts
DELETE /api/pbqs/{id}              - Delete PBQ (admin)
```

### Admin Builder Endpoints

```
GET  /api/admin/pbqs/builder/{id?}    - Builder interface
POST /api/admin/pbqs                   - Create PBQ
PUT  /api/admin/pbqs/{id}             - Update PBQ
GET  /api/admin/pbqs/{id}/preview     - Preview PBQ
POST /api/admin/pbqs/{id}/component-position  - Save position
POST /api/admin/pbqs/upload-background    - Upload image
POST /api/admin/pbqs/{id}/duplicate     - Duplicate PBQ
```

## Usage

### Demo Page

Access the PBQ demo at `/pbq`:

```vue
<PBQRenderer
  pbq-id="pbq_ai_controls_01"
  :is-theme-dark="isThemeDark"
  @submit-success="handleSuccess"
  @submit-error="handleError"
/>
```

### Admin Builder

Access the PBQ builder at `/admin/pbq-builder`:

- Upload background image
- Drag components to position
- Configure correct answers
- Set scoring constraints
- Preview and publish

### JSON-Driven Approach

PBQs are stored as JSON in the database, making them:

- **Easy to edit** - Modify JSON files directly
- **Version control friendly** - Track changes in git
- **Scalable** - Add new PBQs without code changes
- **Reusable** - Share PBQ configurations across environments

## Scoring

### Component-Based Scoring

Each component has a maximum score (default: 1.0). Scoring works as follows:

- **Full credit (1.0)**: All slots match correct answers
- **Partial credit (0.0-0.9)**: Some slots match
- **No credit (0.0)**: No slots match

### Example

```
Component: Cloud control plane
Correct answers: [iam_policies, resource_policies]
User answers: [iam_policies, connection_rate_limits]

Score: 0.5 (1 of 2 correct)
```

## Admin Features

### Builder Interface

1. **Upload background image** - Drag-and-drop or click to upload
2. **Position components** - Drag components to desired positions
3. **Configure options** - Set correct answers for each component
4. **Set constraints** - Define scoring rules
5. **Preview** - Test the PBQ before publishing

### Drag-and-Drop

Components can be repositioned via:

- **Mouse drag** - Click and drag on component
- **Touch drag** - Touch and drag on mobile
- **Precision input** - Enter exact x/y coordinates

## Best Practices

### JSON Schema Design

1. **Use meaningful IDs** - Descriptive component IDs
2. **Include hints** - Add helpful descriptions for options
3. **Balance difficulty** - Mix easy and hard components
4. **Test thoroughly** - Verify all scoring scenarios

### Diagram Design

1. **Clear layout** - Well-spaced, easy to read
2. **High resolution** - At least 1200x900px
3. **Consistent styling** - Uniform component sizes
4. **Accessible colors** - Color-blind friendly

### Scoring Configuration

1. **Fair partial credit** - Reward partial knowledge
2. **No negative marking** - Encourage attempts
3. **Clear rubric** - Document scoring rules

## Future Enhancements

- [ ] Export PBQs as standalone JSON files
- [ ] Import PBQs from JSON
- [ ] Multi-language support
- [ ] Custom component types
- [ ] Timer-based challenges
- [ ] Leaderboards
- [ ] Analytics dashboard

## License

Proprietary to SecureStart™. All rights reserved.
