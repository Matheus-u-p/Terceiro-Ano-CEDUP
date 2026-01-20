unit Uusuarios;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.ListView.Types, FMX.ListView.Appearances, FMX.ListView.Adapters.Base,
  Data.Bind.Controls, FMX.Layouts, Fmx.Bind.Navigator, FMX.ListView,
  FMX.StdCtrls, FMX.DateTimeCtrls, FMX.Edit, FMX.ExtCtrls,
  FMX.Controls.Presentation, System.Rtti, System.Bindings.Outputs,
  Fmx.Bind.Editors, Data.Bind.EngExt, Fmx.Bind.DBEngExt, Data.Bind.Components,
  Data.Bind.DBScope, db;

type
  Tfusuario = class(TForm)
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
    Edit1: TEdit;
    Edit2: TEdit;
    Edit3: TEdit;
    Edit6: TEdit;
    Edit7: TEdit;
    Edit8: TEdit;
    Edit4: TEdit;
    DateEdit1: TDateEdit;
    DateEdit2: TDateEdit;
    Panel2: TPanel;
    Label1: TLabel;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    Label6: TLabel;
    Label7: TLabel;
    Label8: TLabel;
    Label2: TLabel;
    Label9: TLabel;
    ListView1: TListView;
    Label10: TLabel;
    BindNavigator1: TBindNavigator;
    BindSourceDB1: TBindSourceDB;
    BindingsList1: TBindingsList;
    LinkControlToField1: TLinkControlToField;
    LinkControlToField2: TLinkControlToField;
    LinkControlToField3: TLinkControlToField;
    LinkControlToField4: TLinkControlToField;
    LinkControlToField5: TLinkControlToField;
    LinkControlToField6: TLinkControlToField;
    LinkControlToField7: TLinkControlToField;
    LinkControlToField8: TLinkControlToField;
    LinkControlToField9: TLinkControlToField;
    editCod: TEdit;
    LinkControlToField10: TLinkControlToField;
    edtNivel: TEdit;
    Label11: TLabel;
    LinkControlToField11: TLinkControlToField;
    procedure ImageViewer1Click(Sender: TObject);
    procedure ImageViewer2Click(Sender: TObject);
    procedure ImageViewer3Click(Sender: TObject);
    procedure ImageViewer4Click(Sender: TObject);
    procedure ImageViewer6Click(Sender: TObject);
    procedure ImageViewer7Click(Sender: TObject);
    procedure ImageViewer8Click(Sender: TObject);
    procedure ImageViewer9Click(Sender: TObject);
    procedure ImageViewer10Click(Sender: TObject);
    procedure ImageViewer11Click(Sender: TObject);
    procedure ImageViewer12Click(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  fusuario: Tfusuario;

implementation

{$R *.fmx}

uses UModulo;

procedure Tfusuario.ImageViewer10Click(Sender: TObject);
begin
         ShowMessage ('Atividades canceladas!');
          umodulo.modulo.uqUsuarios.Cancel;
end;

procedure Tfusuario.ImageViewer11Click(Sender: TObject);
begin
          // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Refresh;
end;

procedure Tfusuario.ImageViewer12Click(Sender: TObject);
begin
          // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.Modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          close;
end;

procedure Tfusuario.ImageViewer1Click(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.First;
end;

procedure Tfusuario.ImageViewer2Click(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Prior;
end;

procedure Tfusuario.ImageViewer3Click(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Next;
end;

procedure Tfusuario.ImageViewer4Click(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Last;
end;

procedure Tfusuario.ImageViewer6Click(Sender: TObject);
begin
  // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Insert;
end;

procedure Tfusuario.ImageViewer7Click(Sender: TObject);
begin
 // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!' + CHR(13)+
                                 'Cancele, antes de Deletar');
                  End;
                    Exit;

          // Perguntar antes
          if MessageDlg('Deletar Registro?',
                         TmsgDlgType.MTConfirmation,
                         [TMsgDlgBtn.MBYes, TMsgDlgBtn.MBNO],0)
                         = MRYes
             Then Begin
                    umodulo.modulo.uqUsuarios.Delete;   // Excluindo registro
                    ShowMessage ('Excluído com Sucesso!');
             End
             Else ShowMessage ('Não Excluído!')
end;

procedure Tfusuario.ImageViewer8Click(Sender: TObject);
begin
   // Verificar se a tabela está em Inserção ou Edição
          if (umodulo.modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    ShowMessage ('Tabela já está em uso!'+
                                 CHR(13)+
                                 'Cancele, se desejar');
                    Exit;
                  End;
          umodulo.modulo.uqUsuarios.Edit;
end;

procedure Tfusuario.ImageViewer9Click(Sender: TObject);
begin
         { Criticas antes de salvar
            - Verificar se todas as informações estão presentes
          }
          // Verificar se a tabela está em Inserção ou Edição
          If (umodulo.Modulo.uqUsuarios.State) in [dsInsert, dsEdit]
             Then Begin
                    umodulo.Modulo.uqUsuarios.Post; // metodo para gravar
                    ShowMessage ('Dados gravados com sucesso!');
                    Exit;
                  End;
          ShowMessage ('Tabela não está em Edição ou Inserção!'
                        + CHR(13)+
                       'Gravação Cancelada!');
end;

end.
