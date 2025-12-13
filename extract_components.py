#!/usr/bin/env python3
"""
OneUI Component  Extractor
Systematically extract Blade components from OneUI HTML source files
"""

import os
import re
from pathlib import Path
from html.parser import HTMLParser
from collections import defaultdict
import json

SOURCE_DIR = Path("resources/source/src")
OUTPUT_DIR = Path("resources/views/components")
ANALYSIS_DIR = Path("analysis")

class ComponentPattern:
    """Represents a reusable component pattern found in HTML"""
    def __init__(self, name, pattern, category):
        self.name = name
        self.pattern = pattern
        self.category = category
        self.occurrences = []
        self.variations = []
    
    def add_occurrence(self, file, line_num, html):
        self.occurrences.append({
            'file': file,
            'line': line_num,
            'html': html
        })

class OneUIHTMLParser(HTMLParser):
    """Custom HTML parser to extract component patterns"""
    def __init__(self):
        super().__init__()
        self.components = defaultdict(list)
        self.current_file = None
        self.line_num = 0
        
    def extract_alert_patterns(self, html_file):
        """Extract alert component patterns"""
        patterns = []
        with open(html_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Find all alert divs
        alert_pattern = re.compile(
            r'<div\s+class="alert\s+alert-(\w+)(?:\s+([^"]*))?"[^>]*>(.*?)</div>',
            re.DOTALL
        )
        
        for match in alert_pattern.finditer(content):
            alert_type = match.group(1)
            additional_classes = match.group(2) or ''
            content_html = match.group(3)
            
            patterns.append({
                'type': alert_type,
                'classes': additional_classes,
                'content': content_html.strip(),
                'dismissible': 'alert-dismissible' in additional_classes,
                'with_icon': 'd-flex align-items-center' in additional_classes
            })
        
        return patterns
    
    def extract_button_patterns(self, html_file):
        """Extract button component patterns"""
        patterns = []
        with open(html_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Find all buttons
        button_pattern = re.compile(
            r'<(?:button|a)\s+[^>]*class="[^"]*btn\s+btn-([^"\s]+)[^"]*"[^>]*>(.*?)</(?:button|a)>',
            re.DOTALL
        )
        
        for match in button_pattern.finditer(content):
            variant = match.group(1)
            button_content = match.group(2).strip()
            
            patterns.append({
                'variant': variant,
                'content': button_content,
                'has_icon': '<i ' in button_content
            })
        
        return patterns
    
    def extract_block_patterns(self, html_file):
        """Extract block component patterns"""
        patterns = []
        with open(html_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Find block structures
        block_pattern = re.compile(
            r'<div\s+class="block[^"]*"[^>]*>(.*?)</div>(?:\s*</div>)*',
            re.DOTALL
        )
        
        for match in block_pattern.finditer(content):
            block_html = match.group(0)
            
            # Check for block header
            has_header = '<div class="block-header' in block_html
            has_content = '<div class="block-content' in block_html
            has_footer = '<div class="block-footer' in block_html
            
            # Extract classes
            classes_match = re.search(r'class="(block[^"]*)"', block_html)
            classes = classes_match.group(1) if classes_match else ''
            
            patterns.append({
                'classes': classes,
                'has_header': has_header,
                'has_content': has_content,
                'has_footer': has_footer,
                'html': block_html[:200]  # First 200 chars for reference
            })
        
        return patterns
    
    def extract_dropdown_patterns(self, html_file):
        """Extract dropdown component patterns"""
        patterns = []
        with open(html_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Find dropdown structures
        dropdown_pattern = re.compile(
            r'<div\s+class="dropdown[^"]*"[^>]*>(.*?)</div>',
            re.DOTALL
        )
        
        for match in dropdown_pattern.finditer(content):
            dropdown_html = match.group(0)
            
            patterns.append({
                'html': dropdown_html[:300]
            })
        
        return patterns
    
    def extract_nav_patterns(self, html_file):
        """Extract navigation component patterns"""
        patterns = []
        with open(html_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        # Find nav structures
        nav_pattern = re.compile(
            r'<nav[^>]*>(.*?)</nav>',
            re.DOTALL
        )
        
        for match in nav_pattern.finditer(content):
            nav_html = match.group(0)
            
            # Check for nav-tabs, nav-pills, etc.
            has_tabs = 'nav-tabs' in nav_html
            has_pills = 'nav-pills' in nav_html
            
            patterns.append({
                'has_tabs': has_tabs,
                'has_pills': has_pills,
                'html': nav_html[:300]
            })
        
        return patterns


def analyze_html_files():
    """Analyze all HTML files and extract component patterns"""
    parser = OneUIHTMLParser()
    results = {}
    
    html_files = list(SOURCE_DIR.glob("*.html"))
    
    print(f"Found {len(html_files)} HTML files to analyze")
    
    # Analyze specific component types
    component_analyzers = {
        'alerts': ('be_ui_alerts.html', parser.extract_alert_patterns),
        'buttons': ('be_ui_buttons.html', parser.extract_button_patterns),
        'blocks': ('be_blocks_styles.html', parser.extract_block_patterns),
        'dropdowns': ('be_ui_dropdowns.html', parser.extract_dropdown_patterns),
        'navigation': ('be_ui_navigation.html', parser.extract_nav_patterns),
    }
    
    for comp_name, (filename, analyzer_func) in component_analyzers.items():
        file_path = SOURCE_DIR / filename
        if file_path.exists():
            print(f"Analyzing {comp_name} from {filename}...")
            patterns = analyzer_func(file_path)
            results[comp_name] = {
                'file': filename,
                'count': len(patterns),
                'patterns': patterns[:10]  # Limit to first 10 for brevity
            }
    
    return results


def save_analysis(results):
    """Save analysis results to JSON file"""
    ANALYSIS_DIR.mkdir(exist_ok=True)
    
    output_file = ANALYSIS_DIR / "component_patterns.json"
    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(results, f, indent=2, ensure_ascii=False)
    
    print(f"\nAnalysis saved to {output_file}")
    
    # Print summary
    print("\n=== Component Analysis Summary ===")
    for comp_name, data in results.items():
        print(f"{comp_name.upper()}: {data['count']} patterns found in {data['file']}")


def generate_component_template(comp_type, pattern_data):
    """Generate a Blade component template from pattern data"""
    if comp_type == 'alerts':
        return generate_alert_component(pattern_data)
    elif comp_type == 'buttons':
        return generate_button_component(pattern_data)
    elif comp_type == 'blocks':
        return generate_block_component(pattern_data)
    # Add more as needed
    return None


def generate_alert_component(pattern):
    """Generate alert Blade component"""
    template = """@props([
    'type' => 'info',
    'dismissible' => false,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'alert alert-' . $type . ($dismissible ? ' alert-dismissible' : '')]) }} role="alert">
    @if($icon)
        <div class="d-flex align-items-center">
            <i class="fa fa-fw {{ $icon }} me-2"></i>
            <div>{{ $slot }}</div>
        </div>
    @else
        {{ $slot }}
    @endif
    
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>
"""
    return template


def generate_button_component(pattern):
    """Generate button Blade component"""
    template = """@props([
    'variant' => 'primary',
    'size' => null,
    'type' => 'button',
    'outline' => false,
])

@php
    $classes = 'btn';
    $classes .= $outline ? ' btn-outline-' . $variant : ' btn-' . $variant;
    if ($size) {
        $classes .= ' btn-' . $size;
    }
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => $classes]) }}>
    {{ $slot }}
</button>
"""
    return template


def generate_block_component(pattern):
    """Generate block Blade component"""
    template = """@props([
    'title' => null,
    'theme' => null,
    'rounded' => true,
])

@php
    $classes = 'block';
    if ($rounded) {
        $classes .= ' block-rounded';
    }
    if ($theme) {
        $classes .= ' block-themed';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($title)
        <div class="block-header block-header-default">
            <h3 class="block-title">{{ $title }}</h3>
            @isset($options)
                <div class="block-options">
                    {{ $options }}
                </div>
            @endisset
        </div>
    @endif
    
    <div class="block-content">
        {{ $slot }}
    </div>
    
    @isset($footer)
        <div class="block-footer">
            {{ $footer }}
        </div>
    @endisset
</div>
"""
    return template


if __name__ == "__main__":
    print("OneUI Component Extractor")
    print("=" * 50)
    
    # Run analysis
    results = analyze_html_files()
    
    # Save results
    save_analysis(results)
    
    print("\nExtraction completed!")
