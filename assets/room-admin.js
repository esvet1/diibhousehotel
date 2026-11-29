document.querySelector('#diib-gallery-select')?.addEventListener('click', (event) => {
    const field = document.querySelector('#diib-gallery-ids');
    const frame = wp.media({ title: event.currentTarget.textContent, multiple: true, library: { type: 'image' } });
    frame.on('open', () => {
        const selection = frame.state().get('selection');
        field.value.split(',').map(Number).filter(Boolean).forEach((id) => selection.add(wp.media.attachment(id)));
    });
    frame.on('select', () => {
        field.value = frame.state().get('selection').pluck('id').join(',');
    });
    frame.open();
});
