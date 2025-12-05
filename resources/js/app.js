import './bootstrap';

// Pull JS/CSS from all modules so the single Vite build stays in sync.
import.meta.glob('../../Modules/*/resources/assets/js/**/*.js', { eager: true });
import.meta.glob('../../Modules/*/resources/assets/ts/**/*.ts', { eager: true });
import.meta.glob('../../Modules/*/resources/assets/css/**/*.css', { eager: true });
import.meta.glob('../../Modules/*/resources/assets/sass/**/*.scss', { eager: true });
