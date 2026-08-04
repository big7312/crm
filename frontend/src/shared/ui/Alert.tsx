type AlertTone = 'info' | 'success' | 'warning' | 'danger';

type AlertProps = {
  title: string;
  message: string;
  tone?: AlertTone;
};

export function Alert({ title, message, tone = 'info' }: AlertProps) {
  const role = tone === 'danger' ? 'alert' : 'status';

  return (
    <div className={`ui-alert ui-alert-${tone}`} role={role}>
      <p className="ui-alert-title">{title}</p>
      <p className="ui-alert-message">{message}</p>
    </div>
  );
}
