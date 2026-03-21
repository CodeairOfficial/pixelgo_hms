import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// Website Testimonials - matches owner/website/testimonials/index.blade.php
class WebsiteTestimonialsScreen extends StatelessWidget {
  const WebsiteTestimonialsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Testimonials',
      apiPath: 'owner/website/testimonials',
      itemLabel: 'Testimonial',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'designation', label: 'Designation'),
        CrudColumn(key: 'comment', label: 'Comment'),
        CrudColumn(key: 'rating', label: 'Rating'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Name', required: true),
        CrudField(key: 'designation', label: 'Designation'),
        CrudField(key: 'comment', label: 'Comment', type: CrudFieldType.textarea, required: true),
        CrudField(key: 'rating', label: 'Rating (1-5)', type: CrudFieldType.number, required: true, defaultValue: 5),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Website Sliders - matches owner/website/sliders/index.blade.php
class WebsiteSlidersScreen extends StatelessWidget {
  const WebsiteSlidersScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Sliders',
      apiPath: 'owner/website/sliders',
      itemLabel: 'Slider',
      columns: [
        CrudColumn(key: 'title', label: 'Title'),
        CrudColumn(key: 'subtitle', label: 'Subtitle'),
        CrudColumn(key: 'order', label: 'Order'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'title',
      formFields: [
        CrudField(key: 'title', label: 'Title', required: true),
        CrudField(key: 'subtitle', label: 'Subtitle'),
        CrudField(key: 'button_text', label: 'Button Text'),
        CrudField(key: 'button_link', label: 'Button Link'),
        CrudField(key: 'order', label: 'Display Order', type: CrudFieldType.number, defaultValue: 0),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Website FAQs - matches owner/website/faqs/index.blade.php
class WebsiteFaqsScreen extends StatelessWidget {
  const WebsiteFaqsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'FAQs',
      apiPath: 'owner/website/faqs',
      itemLabel: 'FAQ',
      nameKey: 'question',
      columns: [
        CrudColumn(key: 'question', label: 'Question'),
        CrudColumn(key: 'answer', label: 'Answer'),
        CrudColumn(key: 'order', label: 'Order'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'question', label: 'Question', required: true),
        CrudField(key: 'answer', label: 'Answer', type: CrudFieldType.textarea, required: true, maxLines: 4),
        CrudField(key: 'order', label: 'Display Order', type: CrudFieldType.number, defaultValue: 0),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Website Brands - matches owner/website/brands/index.blade.php
class WebsiteBrandsScreen extends StatelessWidget {
  const WebsiteBrandsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Brands',
      apiPath: 'owner/website/brands',
      itemLabel: 'Brand',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'url', label: 'URL'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Brand Name', required: true),
        CrudField(key: 'url', label: 'Website URL'),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Website Features - matches owner/website/features/index.blade.php
class WebsiteFeaturesScreen extends StatelessWidget {
  const WebsiteFeaturesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Features',
      apiPath: 'owner/website/features',
      itemLabel: 'Feature',
      columns: [
        CrudColumn(key: 'title', label: 'Title'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'icon', label: 'Icon'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'title',
      formFields: [
        CrudField(key: 'title', label: 'Title', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea, required: true),
        CrudField(key: 'icon', label: 'Icon Class', hint: 'e.g. las la-wifi'),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}
