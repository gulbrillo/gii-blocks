import { TextareaControl, TextControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';

// Saves when the field is left, so server-rendered previews don't reload for half-typed text.
const LazyTextControl = ({ value, onCommit, multiline = false, ...props }) => {
    const [draft, setDraft] = useState(value || '');
    useEffect(() => setDraft(value || ''), [value]);

    const commit = () => {
        if (draft.trim() !== (value || '')) {
            onCommit(draft.trim());
        }
    };

    const Control = multiline ? TextareaControl : TextControl;
    return (
        <Control
            {...props}
            value={draft}
            onChange={setDraft}
            onBlur={commit}
            onKeyDown={(event) => event.key === 'Enter' && !multiline && commit()}
        />
    );
};

export default LazyTextControl;
