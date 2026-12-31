import { registerBlockType } from '@wordpress/blocks';

import edit from './edit';
import mdiIcon from '../../scripts/mdiIcon';
import metadata from './block.json';

registerBlockType('gii-blocks/division', {
    icon: mdiIcon(metadata.mdiIcon),
    edit,
    save: () => null, // Rendered by render.php.
    __experimentalLabel: ({ name }) => (name || '').replace(/&amp;/g, '&') || undefined,
});
