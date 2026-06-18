/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

class ExtraPropertyDefinitionPage {
  constructor() {
    const grid = new window.prestashop.component.Grid('extra_property_definition');

    grid.addExtension(new window.prestashop.component.GridExtensions.ReloadListExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.ExportToSqlManagerExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.FiltersResetExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.SortingExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.SubmitBulkActionExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.BulkActionCheckboxExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.LinkRowActionExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.SubmitRowActionExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.AsyncToggleColumnExtension());
    grid.addExtension(new window.prestashop.component.GridExtensions.SubmitGridActionExtension());

    this.disableModuleOwnedToggles(grid);
  }

  /**
   * Grays out and blocks toggle switches on rows belonging to a module
   * (module_name column non-empty). These are read-only from the BO.
   */
  private disableModuleOwnedToggles(grid: any): void {
    grid.getContainer().find('table tbody tr').each((_: number, row: HTMLElement) => {
      const $row = $(row);
      const moduleCell = $row.find('td.column-module_name');

      if (moduleCell.length && moduleCell.text().trim() !== '') {
        $row.find('.ps-togglable-row').each((_i: number, toggle: HTMLElement) => {
          $(toggle)
            .css({opacity: '0.4', 'pointer-events': 'none'})
            .attr('title', 'Managed by module — read-only');
        });
      }
    });
  }
}

$(() => {
  new ExtraPropertyDefinitionPage();
});
