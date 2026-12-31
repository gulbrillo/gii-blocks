import { __ } from '@wordpress/i18n';
import { InnerBlocks, InspectorControls, RichText, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, TextControl, ToggleControl } from '@wordpress/components';

// What a new block starts with. Everything can be changed, moved and deleted afterwards.
const TEMPLATE = [
    {
        emblem: 'security',
        name: 'Security',
        slogan: 'Defend the Garden.',
        text: 'In the Security division, you’re the shield between chaos and order. Whether you’re leading a boarding operation, patrolling dangerous sectors, or escorting vulnerable convoys, your mission is clear: keep our members safe.',
        roles: ['Combat pilot', 'Trooper', 'Gunner'],
    },
    {
        emblem: 'industry',
        name: 'Industry',
        slogan: 'Build and supply the Garden.',
        text: 'The backbone of the Garden lies in the hands of our industrious members. From mining rare ores deep in asteroid fields to salvaging derelict ships in forgotten space, Industry ensures our organization has the resources it needs to thrive and expand.',
        roles: ['Miner', 'Salvager', 'Engineer'],
    },
    {
        emblem: 'commerce',
        name: 'Commerce',
        slogan: 'Trade. Negotiate. Prosper.',
        text: 'Commerce is for those who thrive in the markets, the trade lanes, and the bustling stations of the galaxy. Every credit earned fuels the Garden’s next step forward.',
        roles: ['Hauler', 'Logistics'],
    },
    {
        emblem: 'science',
        name: 'Science &amp; Xenology',
        slogan: 'Discover the unknown, expand our knowledge.',
        text: 'Explorers, analysts, and researchers make up the Science &amp; Xenology division. Whether charting new systems, studying alien phenomena, or decoding ancient ruins, you are the mind of the Garden: pushing the boundaries of human understanding and seeking the secrets of the stars.',
        roles: ['Explorer', 'Analyst', 'Researcher', 'Medic'],
    },
    {
        emblem: 'competition',
        name: 'Competition',
        slogan: 'Speed is your weapon. Victory is your goal.',
        text: 'The Competition division is home to the Garden’s elite racers. They push the limits of their ships and their skills, representing us in official events and underground races alike.',
        roles: ['Racer'],
    },
].map((attributes) => ['gii-blocks/division', attributes]);

const Edit = ({ attributes, setAttributes }) => {
    const { title, text, showNav, rolesLabel, visibleRoles } = attributes;
    const blockProps = useBlockProps({ className: 'gii-divs' });
    const innerBlocksProps = useInnerBlocksProps(
        { className: 'gii-divs__list' },
        {
            allowedBlocks: ['gii-blocks/division'],
            template: TEMPLATE,
            renderAppender: InnerBlocks.ButtonBlockAppender,
        }
    );

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Settings', 'gii-blocks')}>
                    <ToggleControl
                        label={__('Show emblems to jump between divisions', 'gii-blocks')}
                        checked={showNav}
                        onChange={(v) => setAttributes({ showNav: v })}
                    />
                    <TextControl
                        label={__('Line above the roles', 'gii-blocks')}
                        value={rolesLabel}
                        onChange={(v) => setAttributes({ rolesLabel: v })}
                    />
                    <RangeControl
                        label={__('Roles shown before "More +"', 'gii-blocks')}
                        min={1}
                        max={12}
                        value={visibleRoles}
                        onChange={(v) => setAttributes({ visibleRoles: v })}
                    />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                <div className="gii-divs__head">
                    <RichText
                        tagName="h2"
                        className="gii-divs__title"
                        allowedFormats={[]}
                        placeholder={__('Heading', 'gii-blocks')}
                        value={title}
                        onChange={(v) => setAttributes({ title: v })}
                    />
                    <RichText
                        tagName="p"
                        className="gii-divs__text"
                        allowedFormats={['core/bold', 'core/italic', 'core/link']}
                        placeholder={__('Intro', 'gii-blocks')}
                        value={text}
                        onChange={(v) => setAttributes({ text: v })}
                    />
                </div>
                <div {...innerBlocksProps} />
            </div>
        </>
    );
};

export default Edit;
