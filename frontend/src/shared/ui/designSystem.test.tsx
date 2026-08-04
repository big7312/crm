import { render, screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';

import { Alert } from './Alert';
import { Badge } from './Badge';
import { Button } from './Button';
import { TextField } from './Field';

describe('design system primitives', () => {
  it('renders accessible buttons and badges', () => {
    render(
      <>
        <Button variant="primary">Salva modifiche</Button>
        <Badge tone="success">Attivo</Badge>
      </>,
    );

    expect(screen.getByRole('button', { name: 'Salva modifiche' })).toBeInTheDocument();
    expect(screen.getByText('Attivo')).toHaveClass('ui-badge-success');
  });

  it('renders danger alerts with alert semantics', () => {
    render(<Alert message="Controlla i dati e riprova." title="Non e stato possibile salvare" tone="danger" />);

    expect(screen.getByRole('alert')).toHaveTextContent('Non e stato possibile salvare');
    expect(screen.getByRole('alert')).toHaveTextContent('Controlla i dati e riprova.');
  });

  it('associates text fields with helper and error messages', () => {
    render(
      <TextField
        error="Campo obbligatorio"
        helperText="Inserisci un valore leggibile."
        label="Nome"
        value=""
        readOnly
      />,
    );

    const input = screen.getByLabelText('Nome');

    expect(input).toHaveAttribute('aria-invalid', 'true');
    expect(input).toHaveAccessibleDescription('Inserisci un valore leggibile. Campo obbligatorio');
  });
});
