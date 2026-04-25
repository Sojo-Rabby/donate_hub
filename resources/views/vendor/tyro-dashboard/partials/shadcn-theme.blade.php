<style>
    /* ============================================
       SHADCN UI THEME VARIABLES
       Customize these variables to match your brand
       Compatible with shadcn/ui theming
    ============================================ */

    :root {
        /* Base radius for components */
        --radius: 0.625rem;

        /* Light mode colors */
        --background: oklch(0.98 0.01 255);
        /* soft gray background */
        --foreground: oklch(0.2 0.02 255);
        /* dark slate text */

        --card: oklch(1 0 0);
        /* pure white cards */
        --card-foreground: oklch(0.2 0.02 255);

        --popover: oklch(1 0 0);
        --popover-foreground: oklch(0.2 0.02 255);

        /* 🔵 Primary Blue */
        --primary: oklch(0.55 0.22 255);
        /* blue */
        --primary-foreground: oklch(0.98 0 0);

        --secondary: oklch(0.95 0.01 255);
        --secondary-foreground: oklch(0.25 0.02 255);

        --muted: oklch(0.95 0.01 255);
        --muted-foreground: oklch(0.55 0.02 255);

        --accent: oklch(0.95 0.02 255);
        --accent-foreground: oklch(0.25 0.02 255);

        /* 🔴 Destructive */
        --destructive: oklch(0.6 0.24 27);
        --destructive-foreground: oklch(1 0 0);

        --border: oklch(0.9 0.01 255);
        --input: oklch(0.9 0.01 255);

        --ring: oklch(0.7 0.15 255);
        /* focus ring */

        /* Chart colors (modern balanced) */
        --chart-1: oklch(0.55 0.22 255);
        /* blue */
        --chart-2: oklch(0.65 0.18 160);
        /* green */
        --chart-3: oklch(0.75 0.18 70);
        /* orange */
        --chart-4: oklch(0.65 0.2 300);
        /* purple */
        --chart-5: oklch(0.6 0.24 27);
        /* red */

        /* Sidebar colors */
        --sidebar: oklch(1 0 0);
        --sidebar-foreground: oklch(0.25 0.02 255);

        --sidebar-primary: oklch(0.55 0.22 255);
        --sidebar-primary-foreground: oklch(1 0 0);

        --sidebar-accent: oklch(0.95 0.01 255);
        --sidebar-accent-foreground: oklch(0.25 0.02 255);

        --sidebar-border: oklch(0.9 0.01 255);
        --sidebar-ring: oklch(0.7 0.15 255);

        /* Extended semantic colors */
        --success: oklch(0.65 0.18 160);
        --success-foreground: oklch(1 0 0);

        --warning: oklch(0.75 0.18 70);
        --warning-foreground: oklch(0.2 0.02 255);

        --info: oklch(0.55 0.22 255);
        --info-foreground: oklch(1 0 0);

        --danger: #ef4444;

        /* Card shadows (slightly improved modern depth) */
        --card-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.04);
        --card-shadow-hover: 0 10px 25px -5px rgb(0 0 0 / 0.08),
            0 8px 10px -6px rgb(0 0 0 / 0.08);
    }

    /* Dark mode colors - using .dark class */
    .dark {
        --background: oklch(0.145 0 0);
        --foreground: oklch(0.985 0 0);
        --card: oklch(0.205 0 0);
        --card-foreground: oklch(0.985 0 0);
        --popover: oklch(0.205 0 0);
        --popover-foreground: oklch(0.985 0 0);
        --primary: oklch(0.922 0 0);
        --primary-foreground: oklch(0.205 0 0);
        --secondary: oklch(0.269 0 0);
        --secondary-foreground: oklch(0.985 0 0);
        --muted: oklch(0.269 0 0);
        --muted-foreground: oklch(0.708 0 0);
        --accent: oklch(0.269 0 0);
        --accent-foreground: oklch(0.985 0 0);
        --destructive: oklch(0.704 0.191 22.216);
        --destructive-foreground: oklch(0.9850 0 0);
        --border: oklch(1 0 0 / 10%);
        --input: oklch(1 0 0 / 15%);
        --ring: oklch(0.556 0 0);

        /* Chart colors (dark mode) */
        --chart-1: oklch(0.488 0.243 264.376);
        --chart-2: oklch(0.696 0.17 162.48);
        --chart-3: oklch(0.769 0.188 70.08);
        --chart-4: oklch(0.627 0.265 303.9);
        --chart-5: oklch(0.645 0.246 16.439);

        /* Sidebar colors (dark mode) */
        --sidebar: oklch(0.205 0 0);
        --sidebar-foreground: oklch(0.985 0 0);
        --sidebar-primary: oklch(0.488 0.243 264.376);
        --sidebar-primary-foreground: oklch(0.985 0 0);
        --sidebar-accent: oklch(0.269 0 0);
        --sidebar-accent-foreground: oklch(0.985 0 0);
        --sidebar-border: oklch(1 0 0 / 10%);
        --sidebar-ring: oklch(0.556 0 0);

        --danger: #f87171;

        /* Extended semantic colors (dark mode) */
        --success: oklch(0.696 0.17 162.48);
        --success-foreground: oklch(0.145 0 0);
        --warning: oklch(0.769 0.188 70.08);
        --warning-foreground: oklch(0.145 0 0);
        --info: oklch(0.488 0.243 264.376);
        --info-foreground: oklch(0.985 0 0);

        /* Card shadows (dark mode) */
        --card-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.2);
        --card-shadow-hover: 0 4px 6px -1px rgb(0 0 0 / 0.3), 0 2px 4px -2px rgb(0 0 0 / 0.2);
    }
</style>