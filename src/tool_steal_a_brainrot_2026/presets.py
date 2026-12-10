"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Base Notes': 'Steal a Brainrot entry called Base Notes.',
    'Money Notes': 'Steal a Brainrot entry called Money Notes.',
    'Character List': 'Character List for Steal a Brainrot.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# gk48-554f
