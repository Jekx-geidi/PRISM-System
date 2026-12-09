import { cleanup, render, screen } from '@testing-library/react';
import axe from 'axe-core';
import { afterEach, describe, expect, it } from 'vite-plus/test';
import InputError from './input-error';

afterEach(cleanup);

describe('InputError', () => {
    it('shows the validation message', () => {
        render(<InputError message="Email is required." />);

        expect(screen.getByText('Email is required.')).toBeTruthy();
    });

    it('renders nothing when there is no message', () => {
        const { container } = render(<InputError />);

        expect(container.innerHTML).toBe('');
    });

    it('has no axe accessibility violations', async () => {
        const { container } = render(
            <InputError message="Email is required." />,
        );

        const results = await axe.run(container);

        expect(results.violations).toEqual([]);
    });
});
