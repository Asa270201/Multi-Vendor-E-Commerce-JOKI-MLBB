import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageProps } from '@/types';
import { Head, Link } from '@inertiajs/react';

export default function Welcome({
    auth,
    laravelVersion,
    phpVersion,
}: PageProps<{ laravelVersion: string; phpVersion: string }>) {
    const handleImageError = () => {
        document
            .getElementById('screenshot-container')
            ?.classList.add('!hidden');
        document.getElementById('docs-card')?.classList.add('!row-span-1');
        document
            .getElementById('docs-card-content')
            ?.classList.add('!flex-row');
        document.getElementById('background')?.classList.add('!hidden');
    };

    return (
        <AuthenticatedLayout>
            <Head title="Welcome" />
            <div className="hero bg-base-200 min-h-[450px]">
                <div className="hero-content flex-col lg:flex-row">
                    <img
                    src="https://static.wikia.nocookie.net/mobile-legends/images/8/88/Hero041-portrait.png"
                    className="max-w-sm rounded-lg shadow-2xl"
                    />
                    <div>
                    <h1 className="text-5xl font-bold">Tempat Joki ML Terpecaya</h1>
                    <p className="py-6">
                       Joki rank ML aman dan cepat, bantu kamu naik ke Mythic tanpa repot. Dijamin cepat, MMR Gacor, dan terpercaya.
                    </p>
                    <button className="btn btn-primary">Get Started</button>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
