import { useEffect, useState } from 'react';

export default function ThemeSwitcher() {
    const [theme, setTheme] = useState<'light' | 'dark'>('light');

    useEffect(() => {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    }, [theme]);

    useEffect(() => {
        const savedTheme = localStorage.getItem('theme') as 'light' | 'dark' | null;
        if (savedTheme) setTheme(savedTheme);
    }, []);

    const toggleTheme = () => {
        // Tambahkan class transisi manual (jika belum ada)
        document.documentElement.classList.add('transition-colors', 'duration-300');
        setTheme((prev) => (prev === 'light' ? 'dark' : 'light'));
    };

    return (
        <div className="fixed bottom-4 left-4 z-50">
            <button
                onClick={toggleTheme}
                className="btn btn-sm btn-outline btn-primary transition-all duration-300"
            >
                {theme === 'light' ? '🌙 Dark Mode' : '☀️ Light Mode'}
            </button>
        </div>
    );
}
