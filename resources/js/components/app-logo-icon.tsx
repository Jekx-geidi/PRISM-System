import type { ImgHTMLAttributes } from 'react';

/** PRISM "P" mark (transparent PNG). Decorative: callers show the name beside it. */
export default function AppLogoIcon(
    props: ImgHTMLAttributes<HTMLImageElement>,
) {
    return (
        <img
            src="/images/prism-mark.png"
            alt=""
            {...props}
            className={`object-contain ${props.className ?? ''}`}
        />
    );
}
