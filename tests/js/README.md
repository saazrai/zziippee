# Frontend Testing with Vitest

This directory contains Vitest tests for Vue components, composables, and page layouts.

## Setup

1. Install dependencies:
```bash
npm install
```

2. Run tests:
```bash
npm run test          # Run all tests
npm run test:watch    # Watch mode
npm run test:ui       # UI mode
npm run test:coverage # Generate coverage report
```

## Test Structure

```
tests/js/
├── setup.ts              # Vitest setup file
├── components/           # Vue component tests
├── pages/               # Page component tests
├── composables/          # Composable tests
└── utils/               # Utility function tests
```

## Writing Tests

### Component Tests
```typescript
import { mount } from '@vue/test-utils';
import MyComponent from '@/components/MyComponent.vue';

describe('MyComponent', () => {
    it('renders correctly', () => {
        const wrapper = mount(MyComponent);
        expect(wrapper.exists()).toBe(true);
    });
});
```

### Composable Tests
```typescript
import { useTheme } from '@/composables/useTheme';

describe('useTheme', () => {
    it('toggles theme', () => {
        const { toggleTheme, isDark } = useTheme();
        // Test logic
    });
});
```

## Coverage Goals

- **Components**: 60% minimum
- **Composables**: 80% minimum
- **Pages**: 50% minimum

Run `npm run test:coverage` to check current coverage.
