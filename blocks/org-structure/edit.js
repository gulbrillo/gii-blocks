import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { CheckboxControl, PanelBody, RangeControl, SelectControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import LazyTextControl from '../../scripts/LazyTextControl';

const TIERS = [
    ['director', __('Director', 'gii-blocks')],
    ['fleetmaster', __('Deputy', 'gii-blocks')],
    ['shipmaster', __('Leadership', 'gii-blocks')],
    ['manager', __('Captains', 'gii-blocks')],
    ['staff', __('Staff', 'gii-blocks')],
];

const EMBLEMS = [
    { value: 'security', label: __('Helmet and swords', 'gii-blocks') },
    { value: 'industry', label: __('Gear', 'gii-blocks') },
    { value: 'commerce', label: __('Ring with four arms', 'gii-blocks') },
    { value: 'science', label: __('DNA', 'gii-blocks') },
    { value: 'competition', label: __('Checkered flag', 'gii-blocks') },
];

const Edit = ({ attributes, setAttributes }) => {
    const { title, subtitle, joinText, showNumbers, activeMonths, buttonText, buttonUrl, teamText, teamOpen, tiers, hidden, showDivisions, divisionsTitle, divisionsText, divisionsUrl, divisions } = attributes;
    const blockProps = useBlockProps();

    const updateDivision = (index, changes) =>
        setAttributes({ divisions: divisions.map((d, i) => (i === index ? { ...d, ...changes } : d)) });

    const checkboxes = (options, name, selected) =>
        options.map(([value, label]) => (
            <CheckboxControl
                key={value}
                label={label}
                checked={selected.includes(value)}
                onChange={(on) => setAttributes({ [name]: on ? [...selected, value] : selected.filter((v) => v !== value) })}
            />
        ));

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Texts', 'gii-blocks')}>
                    <LazyTextControl label={__('Heading', 'gii-blocks')} value={title} onCommit={(v) => setAttributes({ title: v })} />
                    <LazyTextControl multiline label={__('About GII', 'gii-blocks')} value={subtitle} onCommit={(v) => setAttributes({ subtitle: v })} />
                    <LazyTextControl label={__('Join button', 'gii-blocks')} help={__('Only shown when logged out. Empty hides it.', 'gii-blocks')} value={joinText} onCommit={(v) => setAttributes({ joinText: v })} />
                    <LazyTextControl label={__('Discord button', 'gii-blocks')} help={__('Empty hides it.', 'gii-blocks')} value={buttonText} onCommit={(v) => setAttributes({ buttonText: v })} />
                    <LazyTextControl label={__('Discord invite link', 'gii-blocks')} value={buttonUrl} onCommit={(v) => setAttributes({ buttonUrl: v })} />
                </PanelBody>
                <PanelBody title={__('Divisions', 'gii-blocks')} initialOpen={false}>
                    <ToggleControl label={__('Show divisions', 'gii-blocks')} checked={showDivisions} onChange={(v) => setAttributes({ showDivisions: v })} />
                    {showDivisions && (
                        <>
                            <LazyTextControl label={__('Heading', 'gii-blocks')} value={divisionsTitle} onCommit={(v) => setAttributes({ divisionsTitle: v })} />
                            <LazyTextControl multiline label={__('Line below', 'gii-blocks')} value={divisionsText} onCommit={(v) => setAttributes({ divisionsText: v })} />
                            <LazyTextControl label={__('Link for all divisions', 'gii-blocks')} help={__('Like /divisions/. Empty turns the links off.', 'gii-blocks')} value={divisionsUrl} onCommit={(v) => setAttributes({ divisionsUrl: v.trim() })} />
                            {divisions.map((division, index) => (
                                <div key={index} className="gii-videos-channel">
                                    <LazyTextControl label={__('Name', 'gii-blocks')} help={index ? undefined : __('Empty hides the division.', 'gii-blocks')} value={division.name} onCommit={(name) => updateDivision(index, { name })} />
                                    <LazyTextControl label={__('Slogan', 'gii-blocks')} value={division.slogan} onCommit={(slogan) => updateDivision(index, { slogan })} />
                                    <SelectControl label={__('Emblem and picture', 'gii-blocks')} value={division.emblem} options={EMBLEMS} onChange={(emblem) => updateDivision(index, { emblem })} />
                                </div>
                            ))}
                        </>
                    )}
                </PanelBody>
                <PanelBody title={__('Active members and reservists', 'gii-blocks')}>
                    <ToggleControl label={__('Show numbers', 'gii-blocks')} checked={showNumbers} onChange={(v) => setAttributes({ showNumbers: v })} />
                    {showNumbers && (
                        <RangeControl
                            label={__('Months without activity before someone is a reservist', 'gii-blocks')}
                            min={1}
                            max={12}
                            value={activeMonths}
                            onChange={(v) => setAttributes({ activeMonths: v })}
                        />
                    )}
                </PanelBody>
                <PanelBody title={__('Team', 'gii-blocks')}>
                    <LazyTextControl label={__('Panel title', 'gii-blocks')} help={__('Empty shows the team without a panel.', 'gii-blocks')} value={teamText} onCommit={(v) => setAttributes({ teamText: v.trim() })} />
                    {teamText && <ToggleControl label={__('Open from the start', 'gii-blocks')} checked={teamOpen} onChange={(v) => setAttributes({ teamOpen: v })} />}
                </PanelBody>
                <PanelBody title={__('Levels', 'gii-blocks')}>
                    {checkboxes(TIERS, 'tiers', tiers)}
                </PanelBody>
                <PanelBody title={__('Hide members', 'gii-blocks')}>
                    <LazyTextControl label={__('RSI handles, comma-separated', 'gii-blocks')} value={hidden} onCommit={(v) => setAttributes({ hidden: v })} />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                <div className="gii-org-preview">
                    <ServerSideRender block="gii-blocks/org-structure" attributes={attributes} httpMethod="POST" />
                </div>
            </div>
        </>
    );
};

export default Edit;
