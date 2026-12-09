import type { ReactNode } from 'react';

export default function EmptyState({
    title,
    children,
}: {
    title: string;
    children?: ReactNode;
}) {
    return (
        <div className="rounded-xl border border-dashed p-6 text-center">
            <p className="font-medium">{title}</p>
            {children && (
                <div className="mt-2 text-sm text-muted-foreground">
                    {children}
                </div>
            )}
        </div>
    );
}
