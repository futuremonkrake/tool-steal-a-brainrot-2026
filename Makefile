.PHONY: test run install

install:
	pip install -e .

test:
	PYTHONPATH=src python -m unittest discover -s tests -v

run:
	python -m tool_steal_a_brainrot_2026 --list
# qwym-dd99
