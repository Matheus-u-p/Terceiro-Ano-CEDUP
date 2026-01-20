unit Uprodutos;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.ListView.Types, FMX.ListView.Appearances, FMX.ListView.Adapters.Base,
  Data.Bind.Controls, FMX.Layouts, Fmx.Bind.Navigator, FMX.ListView,
  FMX.StdCtrls, FMX.ExtCtrls, FMX.Controls.Presentation, FMX.Edit, FMX.EditBox,
  FMX.SpinBox, FMX.ListBox, FMX.Colors, FMX.ComboEdit;

type
  Tfprodutos = class(TForm)
    Panel1: TPanel;
    Panel4: TPanel;
    ImageViewer1: TImageViewer;
    ImageViewer2: TImageViewer;
    ImageViewer3: TImageViewer;
    ImageViewer4: TImageViewer;
    ImageViewer5: TImageViewer;
    Panel5: TPanel;
    ImageViewer6: TImageViewer;
    ImageViewer7: TImageViewer;
    ImageViewer8: TImageViewer;
    ImageViewer9: TImageViewer;
    ImageViewer10: TImageViewer;
    ImageViewer11: TImageViewer;
    ImageViewer12: TImageViewer;
    Panel2: TPanel;
    Label1: TLabel;
    ListView1: TListView;
    Label10: TLabel;
    Panel3: TPanel;
    Edit1: TEdit;
    Label2: TLabel;
    SpinBox1: TSpinBox;
    Edit2: TEdit;
    Edit3: TEdit;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    BindNavigator1: TBindNavigator;
    ComboEdit1: TComboEdit;
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  fprodutos: Tfprodutos;

implementation

{$R *.fmx}

end.
