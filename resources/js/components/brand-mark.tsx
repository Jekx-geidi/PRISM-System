import { cn } from '@/lib/utils';

/**
 * PRISM emblem from logos/ (pilot branding; not an official barangay seal).
 * Decorative next to the visible "PRISM" wordmark, so alt is empty.
 */
export default function BrandMark({
    size = 64,
    className,
}: {
    size?: number;
    className?: string;
}) {
    return (
        <img
            src={
                size > 64
                    ? '/images/prism-emblem-320.png'
                    : '/images/prism-emblem-128.png'
            }
            width={size}
            height={size}
            alt=""
            className={cn('rounded-full', className)}
        />
    );
}
